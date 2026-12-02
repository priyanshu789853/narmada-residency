<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FoodController extends Controller
{
    private const EXT = ['jpg', 'jpeg', 'png', 'webp'];

    // Captions for the photos you already have (keeps their order too)
    private const OLD = [
        'noodles.jpg'      => 'Noodles',
        'paneer-tikka.jpg' => 'Paneer tikka',
        'paneer-curry.jpg' => 'Paneer dish',
        'breads.jpg'       => 'Fresh breads',
        'starter.jpg'      => 'Starters',
        'platter.jpg'      => 'Noodles and paneer',
        'drinks.jpg'       => 'Cold drinks',
        'staff.jpg'        => 'Served with care',
    ];

    /** Read the food folder: new uploads first (newest on top), then your original photos. */
    public static function photos(): array
    {
        $dir = public_path('images/food');
        if (!File::isDirectory($dir)) {
            return [];
        }

        $files = collect(File::files($dir))
            ->filter(fn($f) => in_array(strtolower($f->getExtension()), self::EXT));

        $old = $files->filter(fn($f) => isset(self::OLD[$f->getFilename()]))
            ->sortBy(fn($f) => array_search($f->getFilename(), array_keys(self::OLD)));

        $new = $files->reject(fn($f) => isset(self::OLD[$f->getFilename()]))
            ->sortByDesc(fn($f) => $f->getMTime());

        return $new->concat($old)
            ->map(fn($f) => [
                'file'    => $f->getFilename(),
                'caption' => self::caption($f->getFilename()),
            ])->values()->all();
    }

    public static function caption(string $file): string
    {
        if (isset(self::OLD[$file])) {
            return self::OLD[$file];
        }
        $name = pathinfo($file, PATHINFO_FILENAME);
        $name = preg_replace('/_[a-z0-9]{6}$/', '', $name);   // remove the random part

        return Str::ucfirst(str_replace('-', ' ', $name));
    }

    public static function isOwner(Request $request): bool
    {
        return (int) $request->session()->get('owner_until', 0) > time();
    }

    // public function unlock(Request $request): JsonResponse
    // {
    //     $request->validate(['key' => ['required', 'string', 'max:200']]);

    //     $real = (string) config('owner.key');
    //     if ($real === '' || !hash_equals($real, (string) $request->input('key'))) {
    //         return response()->json(['ok' => false, 'message' => 'Wrong key.'], 403);
    //     }

    //     $request->session()->regenerate();
    //     $request->session()->put('owner_until', now()->addMinutes(20)->timestamp);

    //     return response()->json(['ok' => true]);
    // }

    public function unlock(Request $request): JsonResponse
    {
        $request->validate(['key' => ['required', 'string', 'max:200']]);

        $real = (string) config('owner.key');
        if ($real === '' || !hash_equals($real, (string) $request->input('key'))) {
            return response()->json(['ok' => false, 'message' => 'Wrong key.'], 403);
        }

        $request->session()->migrate();   // naya session id, par CSRF token wahi rehta hai
        $request->session()->put('owner_until', now()->addMinutes(20)->timestamp);

        return response()->json(['ok' => true, 'token' => csrf_token()]);
    }

    public function lock(Request $request): JsonResponse
    {
        $request->session()->forget('owner_until');

        return response()->json(['ok' => true]);
    }

    public function store(Request $request): JsonResponse
    {
        if (!self::isOwner($request)) {
            return response()->json(['ok' => false, 'message' => 'Please unlock first.'], 403);
        }

        $request->validate([
            'photo'   => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'caption' => ['nullable', 'string', 'max:40'],
        ]);

        $dir  = public_path('images/food');
        File::ensureDirectoryExists($dir);

        $slug = Str::slug((string) $request->input('caption')) ?: 'food';
        $name = $slug . '_' . Str::lower(Str::random(6));

        $saved = $this->process($request->file('photo'), $dir, $name);
        if (!$saved) {
            return response()->json(['ok' => false, 'message' => 'Could not read this photo. Try another one.'], 422);
        }

        return response()->json([
            'ok'      => true,
            'file'    => $saved,
            'url'     => asset('images/food/' . $saved),
            'caption' => self::caption($saved),
        ]);
    }

    public function destroy(Request $request, string $file): JsonResponse
    {
        if (!self::isOwner($request)) {
            return response()->json(['ok' => false, 'message' => 'Please unlock first.'], 403);
        }

        $path = public_path('images/food/' . basename($file));
        if (File::isFile($path)) {
            File::delete($path);
        }

        return response()->json(['ok' => true]);
    }

    /** Resize to max 1200px wide and re-save as JPEG. */
    private function process(UploadedFile $file, string $dir, string $name): ?string
    {
        $path = $file->getRealPath();

        // GD not installed: keep the file as it is
        if (!function_exists('imagecreatefromstring')) {
            $ext = $file->guessExtension() === 'jpeg' ? 'jpg' : $file->guessExtension();
            $file->move($dir, "$name.$ext");

            return "$name.$ext";
        }

        $info = @getimagesize($path);
        if (!$info || $info[0] * $info[1] > 30000000) {      // refuse huge pictures
            return null;
        }

        $src = @imagecreatefromstring(file_get_contents($path));
        if (!$src) {
            return null;
        }

        // Fix phone photos that are rotated
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif  = @exif_read_data($path);
            $o     = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
            $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
            if ($angle) {
                $src = imagerotate($src, $angle, 0);
            }
        }

        $w  = imagesx($src);
        $h  = imagesy($src);
        $nw = min($w, 1200);
        $nh = (int) round($h * $nw / $w);

        $dst = imagecreatetruecolor($nw, $nh);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagejpeg($dst, "$dir/$name.jpg", 82);

        return "$name.jpg";
    }
}
