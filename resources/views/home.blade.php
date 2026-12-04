@php
    // Edit these values only
    $hotelName = 'Hotel Narmada Residency';
    $roomCount = 24;
    $phone = '9589525959';
    $email = 'hotelnarmaaresidencyllp@gmail.com';
    $address = 'Vijay Vihar Colony, Plot No. 10, Barwaha Road, Mandleshwar, Madhya Pradesh 451221';
    $instagram = 'narmadaresidencyhotel';
    $heroTown = 'Maheshwar';

    $gst = '';
    $fssai = '';

    $isVideo = fn($f) => in_array(strtolower(pathinfo($f, PATHINFO_EXTENSION)), ['mp4', 'webm']);
    $mediaUrl = fn($f) => asset(($isVideo($f) ? 'videos/' : 'images/rooms/') . $f);

@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="dark">

    <title>{{ $hotelName }} – {{ $roomCount }} rooms in Mandleshwar</title>
    <meta name="description"
        content="{{ $hotelName }} has {{ $roomCount }} comfortable rooms on Barwaha Road, Mandleshwar. Call {{ $phone }}.">

       
        <meta name="google-site-verification" content="xg0EaoYNURNl5BvONjiJpllHhfh-z-MS5Jm_pdCFuUs" />

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,600;6..96,700&family=Dancing+Script:wght@600&family=Hanken+Grotesk:wght@400;600;700&family=Playfair+Display:ital,wght@0,700;0,800;1,500&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <style>
        :root {
            --c0: #1a0e08;
            --c1: #2a160d;
            --c2: #3d2314;
            --c3: #5a3825;
            --caramel: #d9a35f;
            --caramel-ink: #2a1608;
            --milk: #f3e8da;
            --milk2: #cdb9a3
        }

        html {
            scroll-behavior: smooth;
            background: var(--c1)
        }

        body {
            background: var(--c1);
            color: var(--milk);
            font: 400 17px/1.65 "Hanken Grotesk", system-ui, sans-serif
        }

        h1,
        h2,
        .serif {
            font-family: "Bodoni Moda", Georgia, serif;
            font-weight: 700;
            letter-spacing: -.01em;
            line-height: 1.08
        }

        a {
            color: inherit
        }

        .muted {
            color: var(--milk2)
        }

        .brand {
            font: 700 22px "Bodoni Moda", serif;
            text-decoration: none
        }

        .btn-caramel {
            background: var(--caramel);
            border: 2px solid var(--caramel);
            color: var(--caramel-ink);
            font-weight: 700;
            padding: .8rem 1.5rem;
            border-radius: 999px
        }

        .btn-caramel:hover {
            background: #e6b573;
            border-color: #e6b573;
            color: var(--caramel-ink)
        }

        .btn-ghost {
            border: 2px solid var(--caramel);
            color: var(--caramel);
            font-weight: 700;
            padding: .8rem 1.5rem;
            border-radius: 999px
        }

        .btn-ghost:hover {
            background: var(--caramel);
            color: var(--caramel-ink)
        }

        a:focus-visible,
        .btn:focus-visible,
        button:focus-visible {
            outline: 3px solid var(--caramel);
            outline-offset: 3px
        }

        .hero {
            background:
                linear-gradient(100deg, rgba(26, 14, 8, .93) 0%, rgba(26, 14, 8, .78) 45%, rgba(26, 14, 8, .40) 100%),
                var(--hero-img) center 35% / cover no-repeat
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 69px);
            max-width: 14ch
        }

        .count {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-top: 40px;
            padding-top: 28px;
            border-top: 1px solid var(--c3);
            max-width: 460px
        }

        .count b {
            font: 700 clamp(72px, 10vw, 116px)/.9 "Bodoni Moda", serif;
            color: var(--caramel)
        }

        .count span {
            font-weight: 600;
            color: var(--milk2);
            line-height: 1.35
        }

        .reel {
            position: relative;
            width: min(100%, 440px);
            aspect-ratio: 4/5;
            margin: 0 auto;
            border-radius: 30px;
            overflow: hidden;
            border: 7px solid var(--c3);
            background: #000;
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .7)
        }

        .reel video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .reel button {
            position: absolute;
            right: 12px;
            bottom: 12px;
            border: 0;
            border-radius: 999px;
            padding: 7px 14px;
            font: 600 14px "Hanken Grotesk", sans-serif;
            background: rgba(26, 14, 8, .8);
            color: var(--milk)
        }

        .points {
            background: var(--c0)
        }

        .points .col {
            padding: 20px 12px;
            font-weight: 600;
            text-align: center
        }

        .ph {
            position: relative;
            margin: 0;
            height: clamp(240px, 34vw, 400px);
            overflow: hidden;
            border-radius: 14px;
            background: var(--c2)
        }

        .ph img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .ph figcaption {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 34px 16px 14px;
            font-weight: 600;
            background: linear-gradient(transparent, rgba(26, 14, 8, .85))
        }

        .contact {
            background: var(--c0)
        }

        .cc {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 18px 20px;
            background: var(--c1);
            border: 1px solid var(--c3);
            border-radius: 16px;
            color: inherit;
            text-decoration: none;
            transition: border-color .2s, transform .2s
        }

        a.cc:hover {
            border-color: var(--caramel);
            transform: translateY(-2px)
        }

        .ci {
            flex: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--caramel);
            color: var(--caramel-ink);
            font-size: 19px
        }

        .cl {
            display: block;
            font-size: 14px;
            color: var(--milk2);
            line-height: 1.3
        }

        .cv {
            display: block;
            font-weight: 700;
            line-height: 1.4;
            word-break: break-word
        }

        .cv.big {
            font: 601 clamp(24px, 2.4vw, 16px)/-0.9 "Bodoni Moda", serif;

            color: var(--caramel)
        }

        .map {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 380px;
            border: 1px solid var(--c3);
            border-radius: 16px;
            background: var(--c1)
        }

        @media (prefers-reduced-motion:reduce) {
            a.cc {
                transition: none
            }

            a.cc:hover {
                transform: none
            }
        }

        footer {
            border-top: 1px solid var(--c3);
            color: var(--milk2);
            font-size: 14px
        }

        @media (max-width:767px) {
            .count {
                margin-top: 28px
            }
        }

        @media (prefers-reduced-motion:reduce) {
            html {
                scroll-behavior: auto
            }
        }

        .logo {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--caramel)
        }

        @media (max-width:575px) {
            .brand {
                font-size: 17px
            }

            .logo {
                width: 38px;
                height: 38px
            }
        }

        .ph.tall {
            height: auto;
            aspect-ratio: 3/4
        }

        /* rooms */
        .rc {
            height: 100%;
            background: var(--c2);
            border: 1px solid var(--c3);
            border-radius: 16px;
            overflow: hidden
        }

        .rimg {
            aspect-ratio: 3/2;
            overflow: hidden
        }

        .rimg img,
        .rimg video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: 0;
            transition: opacity .6s ease, transform .5s ease
        }

        .rimg img.on,
        .rimg video.on {
            opacity: 1
        }

        .rc:hover .rimg img {
            transform: scale(1.05)
        }

        .rb {
            padding: 20px 22px 24px
        }

        .rb h3 {
            font: 700 24px "Bodoni Moda", serif;
            margin: 0 0 6px
        }

        .rb p {
            margin: 0;
            color: var(--milk2);
            font-size: 16px
        }

        /* gallery carousel */
        #hotelCarousel {
            border-radius: 16px;
            overflow: hidden;
            background: var(--c2)
        }

        #hotelCarousel .carousel-item img {
            width: 100%;
            aspect-ratio: 13/6;
            object-fit: cover;
            display: block
        }

        #hotelCarousel .carousel-caption {
            left: 0;
            right: 0;
            bottom: 0;
            padding: 56px 24px 48px;
            text-align: left;
            font: 600 20px "Hanken Grotesk", sans-serif;
            background: linear-gradient(transparent, rgba(26, 14, 8, .88))
        }

        #hotelCarousel .carousel-indicators {
            margin-bottom: 12px
        }

        #hotelCarousel .carousel-indicators [data-bs-target] {
            background-color: var(--caramel)
        }

        @media (max-width:767px) {
            #hotelCarousel .carousel-item img {
                aspect-ratio: 4/3
            }

            #hotelCarousel .carousel-caption {
                padding: 36px 16px 40px;
                font-size: 17px
            }
        }

        /* zoom on hover: three-photo row + food photos */
        .ph img {
            transition: transform .5s ease
        }

        .ph:hover img {
            transform: scale(1.07)
        }

        @media (prefers-reduced-motion:reduce) {

            .ph img,
            .rimg img {
                transition: none
            }

            .ph:hover img,
            .rc:hover .rimg img {
                transform: none
            }
        }

        /* fixed header */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(26, 14, 8, .94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--c3)
        }

        html {
            scroll-padding-top: 84px
        }

        /* footer */
        .site-footer {
            background: #150b06;
            border-top: 1px solid var(--c3);
            padding: 56px 0 28px;
            text-align: center;
            font-size: 16px
        }

        .f-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 14px 40px;
            padding-bottom: 40px
        }

        .f-top .fl {
            color: var(--caramel);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            text-decoration: none
        }

        .f-top .fl:hover {
            text-decoration: underline
        }

        .f-cols {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 36px;
            padding-bottom: 40px
        }

        .f-cols h3 {
            font: 700 22px "Bodoni Moda", serif;
            margin: 0 0 14px
        }

        .f-cols ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        .f-cols li {
            margin: 0 0 6px;
            font-weight: 600;
            font-size: 15px;
            color: var(--milk2)
        }

        .f-cols a {
            color: var(--milk);
            text-decoration: none
        }

        .f-cols a:hover {
            color: var(--caramel);
            text-decoration: underline
        }

        .f-social {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 22px
        }

        .f-social a {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--c2);
            color: var(--caramel);
            font-size: 18px;
            text-decoration: none;
            transition: background .2s, color .2s
        }

        .f-social a:hover {
            background: var(--caramel);
            color: var(--caramel-ink)
        }

        .f-note {
            color: var(--milk2);
            font-size: 14px;
            max-width: 70ch;
            margin: 0 auto
        }

        .f-copy {
            color: var(--milk2);
            font-size: 14px;
            border-top: 1px solid var(--c3);
            margin-top: 24px;
            padding-top: 20px
        }

        @media (max-width:991px) {
            .f-cols {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media (max-width:575px) {
            .f-cols {
                grid-template-columns: 1fr
            }
        }

        @media (prefers-reduced-motion:reduce) {
            .f-social a {
                transition: none
            }
        }

        /* food video */
        .food-reel {
            position: relative;
            width: min(100%, 340px);
            aspect-ratio: 4/5.6;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            border: 6px solid var(--c3);
            background: #000;
            box-shadow: 0 24px 50px -20px rgba(0, 0, 0, .7)
        }

        .food-reel video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }
    </style>

    <style>
        #progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--caramel);
            transform: scaleX(0);
            transform-origin: 0 50%;
            z-index: 1100;
            pointer-events: none
        }

        /* header shrinks after scrolling */
        .site-header,
        .site-header .container,
        .site-header .logo {
            transition: padding .25s ease, width .25s ease, height .25s ease, box-shadow .25s ease
        }

        .site-header.scrolled {
            box-shadow: 0 12px 30px -14px rgba(0, 0, 0, .7)
        }

        .site-header.scrolled .container {
            padding-top: .5rem !important;
            padding-bottom: .5rem !important
        }

        .site-header.scrolled .logo {
            width: 38px;
            height: 38px
        }

        /* scroll reveal (classes are added by the script below) */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1)
        }

        .reveal.in {
            opacity: 1;
            transform: none
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(26px)
            }
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(.94) rotate(1.5deg)
            }
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0)
            }

            15% {
                transform: rotate(-18deg)
            }

            30% {
                transform: rotate(16deg)
            }

            45% {
                transform: rotate(-12deg)
            }

            60% {
                transform: rotate(8deg)
            }

            75% {
                transform: rotate(-4deg)
            }
        }

        @keyframes kb {
            from {
                transform: scale(1)
            }

            to {
                transform: scale(1.08)
            }
        }

        @media (prefers-reduced-motion: no-preference) {

            /* hero entrance on page load */
            .hero .col-md-6:first-child>* {
                animation: fadeUp .8s cubic-bezier(.2, .7, .2, 1) backwards
            }

            .hero .col-md-6:first-child>:nth-child(1) {
                animation-delay: .05s
            }

            .hero .col-md-6:first-child>:nth-child(2) {
                animation-delay: .18s
            }

            .hero .col-md-6:first-child>:nth-child(3) {
                animation-delay: .30s
            }

            .hero .col-md-6:first-child>:nth-child(4) {
                animation-delay: .40s
            }

            .hero .col-md-6:first-child>:nth-child(5) {
                animation-delay: .52s
            }

            .hero .reel {
                animation: popIn 1s cubic-bezier(.2, .7, .2, 1) .3s backwards
            }

            /* buttons */
            .btn-caramel,
            .btn-ghost {
                transition: transform .2s ease, box-shadow .2s ease, background .2s, color .2s
            }

            .btn-caramel:hover,
            .btn-ghost:hover {
                transform: translateY(-3px);
                box-shadow: 0 14px 26px -14px rgba(217, 163, 95, .7)
            }

            .btn:hover .fa-phone {
                animation: ring .7s ease
            }

            /* feature strip icons */
            .points i {
                display: inline-block;
                transition: transform .3s ease
            }

            .points .col:hover i {
                transform: translateY(-3px) scale(1.2)
            }

            /* room cards */
            .rc {
                transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease
            }

            .rc:hover {
                transform: translateY(-6px);
                border-color: var(--caramel);
                box-shadow: 0 24px 40px -22px rgba(0, 0, 0, .85)
            }

            /* carousel: slow zoom on the visible photo */
            #hotelCarousel .carousel-item.active img {
                animation: kb 5s ease-out both
            }

            /* footer icons */
            .f-social a {
                transition: background .2s, color .2s, transform .25s ease
            }

            .f-social a:hover {
                transform: translateY(-5px)
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .site-header,
            .site-header .container,
            .site-header .logo {
                transition: none
            }
        }

        /* video inside the "A look inside" row: same height and corners as the photos */
        .reel.reel-row {
            width: 100%;
            height: clamp(240px, 34vw, 400px);
            aspect-ratio: auto;
            margin: 0;
            border: 0;
            border-radius: 14px;
            box-shadow: none
        }
    </style>

    <style>
        /* ===== poster-style hero ===== */
        .hero-logo img {
            display: block;
            width: clamp(150px, 18vw, 210px);
            height: auto;
            margin-left: 100px
        }

        .hero h1.poster-h1 {
            max-width: none;
            font-family: "Playfair Display", Georgia, serif;
            font-weight: 800;
            letter-spacing: -.01em;
            line-height: 1
        }

        .poster-h1 .p1 {
            display: block;
            font-size: clamp(58px, 9vw, 112px);
            padding-bottom: .06em;
            background: linear-gradient(180deg, #ffe58a 0%, #f2c14e 45%, #b8801f 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent
        }

        .poster-h1 .p2 {
            display: block;
            margin-top: 6px;
            font-size: clamp(26px, 3.6vw, 46px);
            font-weight: 700;
            color: #fff
        }

        .poster-h1 .p2 i {
            display: inline-block;
            margin-left: 6px;
            font-size: .6em;
            color: var(--caramel);
            transform: rotate(15deg)
        }

        .p-tag {
            display: flex;
            align-items: center;
            gap: 16px;
            max-width: 520px;
            margin: 16px 0 4px;
            font: italic 500 clamp(20px, 2.4vw, 30px)/1.2 "Playfair Display", serif;
            color: #fff
        }

        .p-tag::before,
        .p-tag::after {
            content: "";
            flex: 0 0 clamp(24px, 5vw, 56px);
            height: 2px;
            background: rgba(255, 255, 255, .75)
        }

        .p-script {
            margin: 6px 0 0;
            font: 600 clamp(32px, 4.2vw, 52px)/1.1 "Dancing Script", cursive;
            color: #f2c14e
        }

        /* hotel photo with the video card in front of it */
        .hero-visual {
            position: relative;
            max-width: 560px;
            margin: 0 0 56px auto
        }

        .hero-building {
            display: block;
            width: 100%;
            height: auto;
            border-radius: 22px;
            border: 6px solid var(--c3);
            box-shadow: 0 30px 60px -20px rgba(0, 0, 0, .7)
        }

        .hero-visual .reel {
            position: absolute;
            left: -26px;
            bottom: -44px;
            width: 44%;
            max-width: 230px;
            margin: 0;
            border-radius: 22px;
            border-width: 5px
        }

        .hero-visual .reel button {
            right: 8px;
            bottom: 8px;
            padding: 5px 10px;
            font-size: 12px
        }

        @media (max-width:767px) {
            .hero-visual {
                margin: 0 auto 56px
            }

            .hero-visual .reel {
                left: 10px
            }
        }

        /* hero entrance delays for the extra items */
        @media (prefers-reduced-motion: no-preference) {
            .hero .col-md-6:first-child>:nth-child(6) {
                animation-delay: .62s
            }

            .hero .col-md-6:first-child>:nth-child(7) {
                animation-delay: .72s
            }

            .hero .col-md-6:first-child>:nth-child(8) {
                animation-delay: .82s
            }
        }

        /* room photos: stacked, change on hover */
        .rimg {
            position: relative;
            display: block;
            width: 100%;
            padding: 0;
            border: 0;
            background: var(--c2);
            cursor: pointer
        }

        .rimg img {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity .6s ease, transform .5s ease
        }

        .rcount {
            position: absolute;
            left: 10px;
            bottom: 10px;
            z-index: 2;
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(26, 14, 8, .85);
            color: var(--milk);
            font: 600 13px "Hanken Grotesk", sans-serif
        }

        .rdots {
            position: absolute;
            right: 12px;
            bottom: 16px;
            z-index: 2;
            display: flex;
            gap: 5px
        }

        .rdots i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .55)
        }

        .rdots i.on {
            background: var(--caramel)
        }

        /* pop-up gallery */
        #roomModal .modal-content {
            background: var(--c1);
            border: 1px solid var(--c3);
            border-radius: 16px;
            overflow: hidden
        }

        #roomModal .modal-header {
            border-color: var(--c3)
        }

        #roomCarousel .carousel-item img,
        #roomCarousel .carousel-item video {
            display: block;
            width: 100%;
            max-height: 78vh;
            object-fit: contain;
            background: #000
        }

        /* keep the arrows off the video's control bar */
        #roomCarousel .carousel-control-prev,
        #roomCarousel .carousel-control-next {
            top: 0;
            bottom: auto;
            height: calc(100% - 64px);
            width: 12%;
        }


        @media (prefers-reduced-motion: reduce) {
            .rimg img {
                transition: none
            }
        }
    </style>

    <style>
        /* room rate table */
        .rate-wrap {
            margin-top: 56px
        }

        .rate-box {
            overflow-x: auto;
            border: 1px solid var(--c3);
            border-radius: 16px;
            background: var(--c2)
        }

        .rate-table {
            width: 100%;
            min-width: 540px;
            border-collapse: collapse;
            color: var(--milk)
        }

        .rate-table th,
        .rate-table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--c3);
            text-align: center
        }

        .rate-table thead th {
            background: var(--c0);
            color: var(--caramel);
            font: 700 20px "Bodoni Moda", serif;
            vertical-align: bottom
        }

        .rate-table thead th:first-child,
        .rate-table tbody th {
            text-align: left
        }

        .rate-table thead small {
            display: block;
            margin-top: 2px;
            font: 500 12px "Hanken Grotesk", sans-serif;
            color: var(--milk2)
        }

        .rate-table tbody th {
            font-weight: 700
        }

        .rate-table tbody td {
            font-size: 18px;
            font-weight: 600
        }

        .rate-table tbody tr:last-child th,
        .rate-table tbody tr:last-child td {
            border-bottom: 0
        }

        .rate-table tbody tr:hover {
            background: rgba(217, 163, 95, .09)
        }

        .rate-notes {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 18px 0 0;
            padding: 0;
            list-style: none
        }

        .rate-notes li {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border: 1px solid rgba(217, 163, 95, .35);
            border-radius: 999px;
            background: rgba(217, 163, 95, .1);
            font-size: 14px;
            font-weight: 600
        }

        .rate-notes i {
            color: var(--caramel)
        }

        /* ===== attractive room cards ===== */
        .room-list .rc {
            display: grid;
            grid-template-columns: 42% 1fr;
            height: auto
        }

        .room-list .rimg {
            aspect-ratio: auto;
            height: 100%;
            min-height: 210px
        }

        .room-list .rb {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 22px 26px
        }

        .room-list .rb h3 {
            font-size: 28px;
            margin: 0 0 4px
        }

        .rbed {
            margin: 0;
            color: var(--milk2);
            font-size: 15px
        }

        .rbed i {
            margin-right: 8px;
            color: var(--caramel)
        }

        .rfeat {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 14px 0 16px;
            padding: 0;
            list-style: none
        }

        .rfeat li {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid rgba(217, 163, 95, .35);
            background: rgba(217, 163, 95, .1);
            color: var(--milk);
            font-size: 13px;
            font-weight: 600
        }

        .rfeat i {
            color: var(--caramel);
            font-size: 12px
        }

        .rlink {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0;
            border: 0;
            background: none;
            color: var(--caramel);
            font: 700 15px "Hanken Grotesk", sans-serif
        }

        .rlink i {
            transition: transform .25s ease
        }

        .rc:hover .rlink i {
            transform: translateX(5px)
        }

        @media (max-width:575px) {
            .room-list .rc {
                grid-template-columns: 1fr
            }

            .room-list .rimg {
                aspect-ratio: 3/2;
                height: auto;
                min-height: 0
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .rlink i {
                transition: none
            }

            .rc:hover .rlink i {
                transform: none
            }
        }

        /* same logo as hero, in header and footer */
        .logo-full {
            display: block;
            width: auto;
            height: 68px;
            transition: height .25s ease
        }

        .site-header.scrolled .logo-full {
            height: 52px
        }

        .site-footer .logo-full {
            height: 100px
        }

        html {
            scroll-padding-top: 96px
        }

        @media (max-width:575px) {
            .logo-full {
                height: 54px
            }

            .site-header.scrolled .logo-full {
                height: 46px
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .logo-full {
                transition: none
            }
        }

        /* room price + book button */
        .rb .rmeta {
            margin: 2px 0 14px;
            color: var(--milk2);
            font-size: 15px
        }

        .rb .rprice {
            font: 700 26px "Bodoni Moda", serif;
            color: var(--caramel)
        }

        .rb .rbook {
            padding: .55rem 1.4rem;
            font-size: 15px
        }

        /* booking pop-up */
        #bookModal .modal-content {
            background: var(--c1);
            border: 1px solid var(--c3);
            border-radius: 16px
        }

        #bookModal .modal-header {
            border-color: var(--c3)
        }

        #bookModal .form-label {
            margin-bottom: 4px;
            font-size: 14px;
            color: var(--milk2)
        }

        #bookModal .form-control,
        #bookModal .form-select {
            background-color: var(--c0);
            border-color: var(--c3);
            color: var(--milk)
        }

        #bookModal .form-control:focus,
        #bookModal .form-select:focus {
            border-color: var(--caramel);
            box-shadow: 0 0 0 .2rem rgba(217, 163, 95, .25)
        }

        #bookModal input[type="date"] {
            color-scheme: dark
        }

        /* compact booking form (no scroll) */
        #bookModal .modal-header {
            padding: 12px 20px
        }

        #bookModal .modal-body {
            padding: 14px 20px 18px
        }

        #bookModal .form-label {
            margin-bottom: 2px;
            font-size: 13px
        }

        #bookModal .form-control,
        #bookModal .form-select {
            padding: .38rem .7rem;
            font-size: 15px
        }
    </style>

</head>

<body>
    <div id="progress" aria-hidden="true"></div>

    <header class="site-header">
        <div class="container py-3 d-flex justify-content-between align-items-center">

            <a class="brand d-flex align-items-center" href="#" aria-label="{{ $hotelName }} – home">
                <img class="logo-full" src="{{ asset('images/hero-logo.png') }}" alt="{{ $hotelName }} logo"
                    width="92" height="68">
            </a>

            <nav class="d-flex align-items-center gap-4 fw-semibold">
                <a class="text-decoration-none d-none d-md-inline" href="#rooms">
                    <i class="fa-solid fa-bed me-2" style="color:var(--caramel)"></i>Rooms
                </a>

                <a class="text-decoration-none d-none d-md-inline" href="#gallery">
                    <i class="fa-solid fa-images me-2" style="color:var(--caramel)"></i>Gallery
                </a>

                <a class="text-decoration-none d-none d-md-inline" href="#contact">
                    <i class="fa-solid fa-address-book me-2" style="color:var(--caramel)"></i>Contact
                </a>

                <a class="btn btn-caramel" href="tel:+91{{ $phone }}">
                    <i class="fa-solid fa-phone me-2"></i>Call us
                </a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" style="--hero-img:url('{{ asset('images/hotel-night.jpg') }}')">
            <div class="container py-md-5">
                <div class="row align-items-center gy-5">

                    <div class="col-md-6">

                        <h1 class="poster-h1">
                            <span class="p1">Embrace</span>
                            <span class="p2">The Natural Beauty <i class="fa-solid fa-leaf"></i></span>
                        </h1>

                        <div class="p-tag"><span>Your perfect retreat</span></div>
                        <div class="p-script">Stay • Relax • Explore</div>

                        <p class="my-3" style="max-width:38ch;color:var(--milk);font-size:18px">
                            Experience comfort, luxury and warm hospitality at Hotel Narmada, {{ $heroTown }}.
                        </p>

                        <a class="btn btn-caramel" href="tel:+91{{ $phone }}"><i
                                class="fa-solid fa-phone me-2"></i>Call us</a>

                        <a class="btn btn-ghost"
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($hotelName . ' ' . $address) }}"
                            target="_blank" rel="noopener"><i class="fa-solid fa-diamond-turn-right me-2"></i>Get
                            directions</a>

                        <div class="count">
                            <b>{{ $roomCount }}</b>
                            <span>Rooms at<br>{{ $hotelName }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="hero-visual">
                            <img class="hero-building" src="{{ asset('images/hotel-night.jpg') }}"
                                alt="{{ $hotelName }} building at sunset" width="1096" height="988">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="points">
            <div class="container">

                <div class="row row-cols-2 row-cols-md-5 g-0 justify-content-center">
                    <div class="col"><i class="fa-solid fa-bed me-2" style="color:var(--caramel)"></i>Spacious and
                        comfortable rooms</div>

                    <div class="col"><i class="fa-solid fa-wifi me-2" style="color:var(--caramel)"></i>Free Wi-Fi
                    </div>

                    <div class="col"><i class="fa-solid fa-square-parking me-2"
                            style="color:var(--caramel)"></i>Parking</div>

                    <div class="col"><i class="fa-solid fa-utensils me-2" style="color:var(--caramel)"></i>Fine Dine
                        Restaurant</div>

                    <div class="col"><i class="fa-solid fa-champagne-glasses me-2"
                            style="color:var(--caramel)"></i>Banquet
                        Hall</div>

                    <div class="col"><i class="fa-solid fa-taxi me-2" style="color:var(--caramel)"></i>All Taxi
                        Service
                        Available (Chargeable)</div>

                    <div class="col"><i class="fa-solid fa-bowl-food me-2"
                            style="color:var(--caramel)"></i>Delicious
                        food</div>

                    <div class="col"><i class="fa-solid fa-location-dot me-2"
                            style="color:var(--caramel)"></i>Prime
                        location</div>
                </div>
            </div>
        </section>

        <section class="py-5" id="rooms">
            <div class="container py-4">
                <h2 class="fs-1 mb-2">Our rooms</h2>
                <p class="muted mb-4">{{ $roomCount }} comfortable air-conditioned rooms.</p>

                @php
                    $rooms = [
                        [
                            'name' => 'Premium room',
                            'price' => 3500,
                            'count' => 17,
                            'photos' => [
                                'double.jpg',
                                'premium-2.jpg',
                                'premium-4.jpg',
                                'premium-5.jpg',
                                'premium-6.jpg',
                            ],
                        ],

                        [
                            'name' => 'Twin bed room (1+1)',
                            'price' => 3500,
                            'count' => 3,
                            'photos' => ['twin.jpg', 'twin-2.jpg', 'twin-3.jpg'],
                        ],

                        [
                            'name' => 'Suit room',
                            'price' => 6000,
                            'count' => 2,
                            'photos' => ['deluxe.jpg', 'executive-2.jpg'],
                        ],

                        [
                            'name' => 'Executive room',
                            'price' => 2000,
                            'count' => 1,
                            'photos' => ['executive-room.mp4'],
                        ],
                    ];

                    $roomData = collect($rooms)
                        ->map(
                            fn($r) => [
                                'name' => $r['name'],
                                'photos' => array_map(
                                    fn($p) => [
                                        'src' => $mediaUrl($p),
                                        'type' => $isVideo($p) ? 'video' : 'image',
                                    ],
                                    $r['photos'],
                                ),
                            ],
                        )
                        ->values();

                    // details for the booking form
                    $bookData = collect($rooms)
                        ->map(
                            fn($r) => [
                                'name' => $r['name'],
                                'price' => $r['price'],
                                'count' => $r['count'],
                            ],
                        )
                        ->values();
                @endphp

                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-4">
                    @foreach ($rooms as $i => $room)
                        @continue(empty($room['photos']))
                        <div class="col">
                            <article class="rc">
                                <button type="button" class="rimg" data-bs-toggle="modal"
                                    data-bs-target="#roomModal" data-room="{{ $i }}"
                                    aria-label="See all photos of {{ $room['name'] }}">

                                    @foreach ($room['photos'] as $k => $p)
                                        @if ($isVideo($p))
                                            <video src="{{ $mediaUrl($p) }}" muted loop playsinline
                                                preload="metadata"
                                                @if ($loop->first) class="on" @endif></video>
                                        @else
                                            <img src="{{ $mediaUrl($p) }}"
                                                alt="{{ $room['name'] }} photo {{ $k + 1 }}"
                                                @if ($loop->first) class="on" @else loading="lazy" @endif>
                                        @endif
                                    @endforeach

                                    <span class="rcount"><i
                                            class="fa-regular fa-images me-1"></i>{{ count($room['photos']) }}
                                        photos</span>
                                    <span class="rdots" aria-hidden="true">
                                        @foreach ($room['photos'] as $k => $p)
                                            <i @if ($loop->first) class="on" @endif></i>
                                        @endforeach
                                    </span>
                                </button>

                                <div class="rb">
                                    <h3>{{ $room['name'] }}</h3>
                                    <p class="rmeta">
                                        <span class="rprice">₹{{ number_format($room['price']) }}</span> per night
                                        · {{ $room['count'] }} rooms
                                    </p>
                                    <button type="button" class="btn btn-caramel rbook" data-bs-toggle="modal"
                                        data-bs-target="#bookModal" data-book="{{ $i }}"
                                        aria-label="Book {{ $room['name'] }}">
                                        <i class="fa-solid fa-calendar-check me-2"></i>Book now
                                    </button>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @php
                    $rates = [
                        ['Single', 2000, 2200, 3200],
                        ['Double', 2500, 2700, 4200],
                        ['Triple', 3000, 3500, 4800],
                        ['Extra person', 700, 1000, 1500],
                    ];
                @endphp

                <div class="rate-wrap">
                    <h3 class="fs-2 mb-1">Room rates</h3>
                    <p class="muted mb-3">Rates per night. All rates include GST.</p>

                    <div class="rate-box">
                        <table class="rate-table">
                            <thead>
                                <tr>
                                    <th scope="col">Room type</th>
                                    <th scope="col">EP<small>Room only</small></th>
                                    <th scope="col">CP<small>Room with breakfast</small></th>
                                    <th scope="col">MAP<small>Breakfast + one main meal</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rates as $r)
                                    <tr>
                                        <th scope="row">{{ $r[0] }}</th>
                                        <td>₹{{ number_format($r[1]) }}</td>
                                        <td>₹{{ number_format($r[2]) }}</td>
                                        <td>₹{{ number_format($r[3]) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <ul class="rate-notes">
                        <li><i class="fa-solid fa-utensils"></i>Buffet breakfast 8:00 AM to 10:00 AM</li>

                        <li><i class="fa-solid fa-bed"></i>Extra mattress is chargeable</li>

                        <li><i class="fa-solid fa-clock"></i>Check-in 12:00 pm · Check-out 10:00 am</li>

                        <li><i class="fa-solid fa-square-parking"></i>Parking for cars, buses and travellers</li>

                        <li><i class="fa-solid fa-van-shuttle"></i>Free dormitory for drivers</li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="py-3" id="gallery">
            <div class="container py-4">

                {{-- Row of three photos --}}
                <h2 class="fs-1 mb-2">A look inside</h2>
                <p class="muted mb-4">Our front entrance, reception and rooms.</p>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <figure class="ph"><img src="{{ asset('images/building.jpg') }}"
                                alt="Front of {{ $hotelName }}" loading="lazy">
                            <figcaption>Hotel front</figcaption>
                        </figure>
                    </div>

                    <div class="col-6 col-md">
                        <figure class="ph"><img src="{{ asset('images/reception.jpg') }}" alt="Reception desk"
                                loading="lazy">
                            <figcaption>Reception</figcaption>
                        </figure>
                    </div>

                    <div class="col-6 col-md">
                        <figure class="ph"><img src="{{ asset('images/desk.jpg') }}" alt="Work desk in a room"
                                loading="lazy">
                            <figcaption>Room desk</figcaption>
                        </figure>
                    </div>

                    <div class="col-12 col-md">
                        <div class="reel reel-row">
                            <video id="reel" autoplay muted loop playsinline preload="metadata"
                                poster="{{ asset('images/reception.jpg') }}">
                                <source src="{{ asset('videos/hotel.mp4') }}" type="video/mp4">
                            </video>
                            <button type="button" id="snd">Sound on</button>
                        </div>
                    </div>
                </div>

                {{-- Carousel --}}
                <h2 class="fs-1 mt-5 mb-2">Around the hotel</h2>
                <p class="muted mb-4">Our corridors, restaurant and banquet hall.</p>

                @php
                    $slides = [
                        ['images/gallery/corridor-1.jpg', 'Corridor'],
                        ['images/gallery/restaurant-1.jpg', 'Restaurant'],
                        ['images/gallery/banquet.jpg', 'Banquet hall'],
                        ['images/gallery/corridor-2.jpg', 'Corridor'],
                        ['images/gallery/restaurant-4.jpg', 'Restaurant'],
                        ['images/gallery/restaurant-2.jpg', 'Restaurant'],
                        ['images/gallery/restaurant-3.jpg', 'Restaurant'],
                    ];
                @endphp

                <div id="hotelCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                    data-bs-interval="2000">

                    <div class="carousel-indicators">
                        @foreach ($slides as $i => $s)
                            <button type="button" data-bs-target="#hotelCarousel"
                                data-bs-slide-to="{{ $i }}"
                                @if ($loop->first) class="active" aria-current="true" @endif
                                aria-label="Photo {{ $i + 1 }}"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @foreach ($slides as $s)
                            <div class="carousel-item @if ($loop->first) active @endif">
                                <img src="{{ asset($s[0]) }}" alt="{{ $s[1] }}"
                                    @if (!$loop->first) loading="lazy" @endif>
                                <div class="carousel-caption">{{ $s[1] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#hotelCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#hotelCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

                {{-- Food photos --}}
                @php
                    $food = [
                        ['noodles.jpg', 'Noodles'],
                        ['paneer-tikka.jpg', 'Paneer tikka'],
                        ['paneer-curry.jpg', 'Paneer dish'],
                        ['breads.jpg', 'Fresh breads'],
                        ['starter.jpg', 'Starters'],
                        ['platter.jpg', 'Noodles and paneer'],
                        ['drinks.jpg', 'Cold drinks'],
                        ['staff.jpg', 'Served with care'],
                    ];
                @endphp

                <h2 class="fs-1 mt-5 mb-2" id="food">From our kitchen</h2>
                <p class="muted mb-4">Fresh food and cold drinks, served at the hotel.</p>

                <div class="row g-4 align-items-start">

                    {{-- video --}}
                    <div class="col-lg-4">
                        <div class="food-reel">
                            <video id="foodVideo" autoplay muted loop playsinline preload="metadata"
                                poster="{{ asset('images/food-poster.jpg') }}">
                                <source src="{{ asset('videos/food.mp4') }}" type="video/mp4">
                            </video>
                        </div>
                    </div>

                    {{-- photos --}}
                    <div class="col-lg-8">
                        <div class="row row-cols-2 row-cols-md-4 g-3">
                            @foreach ($food as $item)
                                <div class="col">
                                    <figure class="ph tall">
                                        <img src="{{ asset('images/food/' . $item[0]) }}" alt="{{ $item[1] }}"
                                            loading="lazy">
                                        <figcaption>{{ $item[1] }}</figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact py-5" id="contact">
            <div class="container py-4">
                <h2 class="fs-1 mb-2">Contact us</h2>
                <p class="muted mb-4">We are open 24 hours. Call, email or visit us.</p>

                <div class="row g-4">
                    <div class="col-lg-5 d-grid gap-3 align-content-start">

                        <a class="cc" href="tel:+91{{ $phone }}">
                            <span class="ci"><i class="fa-solid fa-phone"></i></span>
                            <span>
                                <span class="cl">Call us</span>
                                <span class="cv big">{{ $phone }}</span>
                            </span>
                        </a>

                        <div class="cc">
                            <span class="ci"><i class="fa-solid fa-location-dot"></i></span>
                            <span>
                                <span class="cl">Address</span>
                                <address class="cv mb-0">{{ $hotelName }}, {{ $address }}</address>
                                <span class="cl mt-1"><i class="fa-solid fa-clock me-1"></i>Open 24 hours</span>
                                <a class="btn btn-ghost mt-2" style="padding:.45rem 1.1rem;font-size:15px"
                                    href="https://www.google.com/maps/search/?api=1&query={{ urlencode($hotelName . ' ' . $address) }}"
                                    target="_blank" rel="noopener"><i
                                        class="fa-solid fa-diamond-turn-right me-2"></i>Get directions</a>
                            </span>
                        </div>

                        <a class="cc" href="mailto:{{ $email }}">
                            <span class="ci"><i class="fa-solid fa-envelope"></i></span>
                            <span>
                                <span class="cl">Email</span>
                                <span class="cv">{{ $email }}</span>
                            </span>
                        </a>

                        <a class="cc" href="https://www.instagram.com/{{ $instagram }}" target="_blank"
                            rel="noopener">
                            <span class="ci"><i class="fa-brands fa-instagram"></i></span>
                            <span>
                                <span class="cl">Instagram</span>
                                <span class="cv">{{ $instagram }}</span>
                            </span>
                        </a>
                    </div>

                    <div class="col-lg-7">
                        <iframe class="map" title="Map showing {{ $hotelName }}" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" allowfullscreen
                            src="https://www.google.com/maps?q={{ urlencode($hotelName . ' ' . $address) }}&output=embed"></iframe>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="roomModal" tabindex="-1" aria-labelledby="roomModalTitle" aria-hidden="true"
        data-bs-theme="dark">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-4" id="roomModalTitle"></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="roomCarousel" class="carousel slide">
                        <div class="carousel-inner" id="roomSlides"></div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bookModal" tabindex="-1" aria-labelledby="bookTitle" aria-hidden="true"
        data-bs-theme="dark">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-4" id="bookTitle">Book your stay</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="bookForm">
                        <div class="row g-2">

                            {{-- line 1 --}}
                            <div class="col-12 col-md-8">
                                <label class="form-label" for="bRoom">Room type</label>
                                <select class="form-select" id="bRoom">
                                    @foreach ($rooms as $i => $room)
                                        @if (!empty($room['photos']))
                                            <option value="{{ $i }}">{{ $room['name'] }} –
                                                ₹{{ number_format($room['price']) }} per night</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label" for="bName">Your name</label>
                                <input class="form-control" type="text" id="bName" maxlength="60"
                                    autocomplete="name" required>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label" for="bIn">Stay From</label>
                                <input class="form-control" type="date" id="bIn" required>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label" for="bOut">Stay Till</label>
                                <input class="form-control" type="date" id="bOut" required>
                            </div>

                            {{-- line 2 --}}
                            <div class="col-6 col-md-2">
                                <label class="form-label" for="bRooms">Rooms</label>
                                <input class="form-control" type="number" id="bRooms" min="1"
                                    value="1" required>
                            </div>

                            <div class="col-6 col-md-2">
                                <label class="form-label" for="bGuests">Guests</label>
                                <input class="form-control" type="number" id="bGuests" min="1"
                                    max="30" value="2" required>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label" for="bPhone">Mobile number</label>
                                <input class="form-control" type="tel" id="bPhone" inputmode="numeric"
                                    maxlength="10" pattern="[6-9][0-9]{9}" title="Enter a 10-digit mobile number"
                                    autocomplete="tel-national" required>
                            </div>

                            {{-- line 3 --}}
                            <div class="col-8">
                                <label class="form-label" for="bNote">Special request (optional)</label>
                                <input class="form-control" type="text" id="bNote" maxlength="200">
                            </div>
                        </div>

                        <p class="small mt-2 mb-0" id="bEst" style="color:var(--caramel);font-weight:600"></p>
                        <p class="small muted mb-2">Your room is confirmed only after the hotel replies.</p>

                        {{-- line 4 --}}
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <button type="submit" class="btn btn-caramel flex-fill">
                                <i class="fa-brands fa-whatsapp me-2"></i>Send on WhatsApp
                            </button>
                            <button type="button" id="bMail" class="btn btn-ghost flex-fill">
                                <i class="fa-solid fa-envelope me-2"></i>Send by email
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container">

            {{-- logo and quick links --}}
            <div class="f-top">

                <a class="brand d-flex align-items-center" href="#" aria-label="{{ $hotelName }} – home">
                    <img class="logo-full" src="{{ asset('images/hero-logo.png') }}" width="136" height="100">
                </a>

                <a class="fl" href="#rooms">Rooms</a>
                <a class="fl" href="#gallery">Gallery</a>
                <a class="fl" href="#food">Kitchen</a>
                <a class="fl" href="#contact">Contact</a>
            </div>

            {{-- four columns --}}
            <div class="f-cols">
                <div>
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#">Home</a></li>
                        <li><a href="#rooms">Our rooms</a></li>
                        <li><a href="#gallery">Photo gallery</a></li>
                        <li><a href="#food">From our kitchen</a></li>
                        <li><a href="#contact">Contact us</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Our Facilities</h3>
                    <ul>
                        <li>{{ $roomCount }} air-conditioned rooms</li>
                        <li>Free Wi-Fi</li>
                        <li>Restaurant</li>
                        <li>Banquet hall</li>
                        <li>Open 24 hours</li>
                    </ul>
                </div>

                <div>
                    <h3>Contact</h3>
                    <ul>
                        <li><a href="tel:+91{{ $phone }}">{{ $phone }}</a></li>
                        <li><a class="text-break" href="mailto:{{ $email }}">{{ $email }}</a></li>
                        <li><a href="https://www.instagram.com/{{ $instagram }}" target="_blank"
                                rel="noopener">Instagram</a></li>
                    </ul>
                </div>

                <div>
                    <h3>Find Us</h3>
                    <ul>
                        <li>{{ $hotelName }}</li>
                        <li>{{ $address }}</li>
                        <li><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($hotelName . ' ' . $address) }}"
                                target="_blank" rel="noopener">Get directions</a></li>
                    </ul>
                </div>
            </div>

            {{-- icons --}}
            <div class="f-social">
                <a href="https://www.instagram.com/{{ $instagram }}" target="_blank" rel="noopener"
                    aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="tel:+91{{ $phone }}" aria-label="Call us"><i class="fa-solid fa-phone"></i></a>
                <a href="mailto:{{ $email }}" aria-label="Email us"><i class="fa-solid fa-envelope"></i></a>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($hotelName . ' ' . $address) }}"
                    target="_blank" rel="noopener" aria-label="Find us on the map"><i
                        class="fa-solid fa-location-dot"></i></a>
            </div>

            <p class="f-note">Photos and details on this website are for information. Please call us to confirm room
                availability and rates.</p>

            <div class="f-copy">
                <div>© {{ date('Y') }} {{ $hotelName }}. All rights reserved.</div>

                <div class="mt-1">Check-in 12:00 pm · Check-out 10:00 am · Open 24 hours · All rates per night</div>

                @if ($gst || $fssai)
                    <div class="mt-1">
                        @if ($gst)
                            GSTIN: {{ $gst }}
                        @endif
                        @if ($gst && $fssai)
                            ·
                        @endif
                        @if ($fssai)
                            FSSAI Lic. No.: {{ $fssai }}
                        @endif
                    </div>
                @endif

                <div class="mt-2">
                    Designed &amp; Developed by <strong>Priyanshu Gautam | +91 7067185154</strong>
                    · <a href="#" class="text-decoration-none" style="color:var(--caramel)">Back to top ↑</a>
                </div>
            </div>

        </div>
    </footer>

    <script>
        (function() {
            var v = document.getElementById('reel'),
                b = document.getElementById('snd');
            b.addEventListener('click', function() {
                v.muted = !v.muted;
                b.textContent = v.muted ? 'Sound on' : 'Sound off';
                if (v.paused) v.play();
            });
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                v.removeAttribute('autoplay');
                v.pause();
            }

            ['foodVideo', 'roomVideo'].forEach(function(id) {
                var el = document.getElementById(id);
                if (el && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    el.removeAttribute('autoplay');
                    el.pause();
                }
            });

        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function() {
            var BOOK = @json($bookData);
            var PHONE = @json($phone);
            var EMAIL = @json($email);
            var HOTEL = @json($hotelName);

            var modal = document.getElementById('bookModal');
            var form = document.getElementById('bookForm');
            var sel = document.getElementById('bRoom'),
                nameEl = document.getElementById('bName'),
                phoneEl = document.getElementById('bPhone'),
                inEl = document.getElementById('bIn'),

                outEl = document.getElementById('bOut'),
                roomsEl = document.getElementById('bRooms'),
                guestsEl = document.getElementById('bGuests'),

                noteEl = document.getElementById('bNote'),
                estEl = document.getElementById('bEst');

            function iso(d) {
                var m = d.getMonth() + 1,
                    day = d.getDate();
                return d.getFullYear() + '-' + (m < 10 ? '0' : '') + m + '-' + (day < 10 ? '0' : '') + day;
            }

            function toDate(v) {
                return new Date(v + 'T00:00:00');
            }

            function fmt(v) {
                return toDate(v).toLocaleDateString('en-IN', {
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric'
                });
            }

            function nights() {
                if (!inEl.value || !outEl.value) {
                    return 0;
                }
                return Math.round((toDate(outEl.value) - toDate(inEl.value)) / 86400000);
            }

            function setMin() {
                var today = new Date();
                inEl.min = iso(today);
                if (inEl.value && inEl.value < inEl.min) {
                    inEl.value = '';
                }
                var next = inEl.value ? toDate(inEl.value) : new Date(today);
                next.setDate(next.getDate() + 1);
                outEl.min = iso(next);
                if (outEl.value && outEl.value < outEl.min) {
                    outEl.value = '';
                }
            }

            function estimate() {
                var r = BOOK[sel.value];
                roomsEl.max = r.count;
                if (+roomsEl.value > r.count) {
                    roomsEl.value = r.count;
                }
                var n = nights(),
                    q = +roomsEl.value || 1;
                estEl.textContent = n > 0 ?
                    'Approx. ₹' + (r.price * n * q).toLocaleString('en-IN') + ' for ' + n + ' night' + (n > 1 ? 's' :
                        '') +
                    ', ' + q + ' room' + (q > 1 ? 's' : '') + '. The hotel confirms the final rate.' :
                    'Rate: ₹' + r.price.toLocaleString('en-IN') + ' per night.';
            }

            function message() {
                var r = BOOK[sel.value],
                    n = nights();
                var lines = [
                    'Hello ' + HOTEL + ', I would like to book a room.', '',
                    'Room type: ' + r.name + ' (Rs ' + r.price + ' per night)',
                    'Name: ' + nameEl.value.trim(),
                    'Phone: ' + phoneEl.value.trim(),
                    'Rooms: ' + roomsEl.value,
                    'Guests: ' + guestsEl.value,
                    'Check-in: ' + fmt(inEl.value),
                    'Check-out: ' + fmt(outEl.value) + ' (' + n + ' night' + (n > 1 ? 's' : '') + ')',

                ];
                if (noteEl.value.trim()) {
                    lines.push('Request: ' + noteEl.value.trim());
                }
                return lines.join('\n');
            }

            modal.addEventListener('show.bs.modal', function(e) {
                var b = e.relatedTarget;
                if (b && b.dataset.book !== undefined) {
                    sel.value = b.dataset.book;
                }
                setMin();
                estimate();
            });
            [sel, roomsEl].forEach(function(el) {
                el.addEventListener('input', estimate);
            });
            [inEl, outEl].forEach(function(el) {
                el.addEventListener('change', function() {
                    setMin();
                    estimate();
                });
            });

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                window.open('https://wa.me/91' + PHONE + '?text=' + encodeURIComponent(message()), '_blank',
                    'noopener');
            });
            document.getElementById('bMail').addEventListener('click', function() {
                if (!form.reportValidity()) {
                    return;
                }
                location.href = 'mailto:' + EMAIL + '?subject=' + encodeURIComponent('Room booking request – ' +
                        BOOK[sel.value].name) +
                    '&body=' + encodeURIComponent(message());
            });
        })();
    </script>

    <script>
        (function() {
            var ROOMS = @json($roomData);
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            /* hover: cycle this room's photos and videos */
            document.querySelectorAll('.rc').forEach(function(card) {
                var media = card.querySelectorAll('.rimg img, .rimg video');
                var dots = card.querySelectorAll('.rdots i');
                if (!media.length || reduce) {
                    return;
                }

                function isVid(el) {
                    return el.tagName === 'VIDEO';
                }

                /* only one item (e.g. a single video): play on hover */
                if (media.length === 1) {
                    var only = media[0];
                    if (isVid(only)) {
                        card.addEventListener('mouseenter', function() {
                            only.play().catch(function() {});
                        });
                        card.addEventListener('mouseleave', function() {
                            only.pause();
                            only.currentTime = 0;
                        });
                    }
                    return;
                }

                var i = 0,
                    timer = null;

                function show(n) {
                    media[i].classList.remove('on');
                    if (dots[i]) dots[i].classList.remove('on');
                    if (isVid(media[i])) media[i].pause();

                    i = n;

                    media[i].classList.add('on');
                    if (dots[i]) dots[i].classList.add('on');
                    if (isVid(media[i])) {
                        media[i].currentTime = 0;
                        media[i].play().catch(function() {});
                    }
                }

                function next() {
                    show((i + 1) % media.length);
                    // videos stay longer than photos
                    timer = setTimeout(next, isVid(media[i]) ? 4000 : 1100);
                }

                function start() {
                    if (timer) return;
                    next();
                }

                function stop() {
                    clearTimeout(timer);
                    timer = null;
                    show(0);
                    if (isVid(media[0])) media[0].pause();
                }

                card.addEventListener('mouseenter', start);
                card.addEventListener('mouseleave', stop);
                card.addEventListener('focusin', start);
                card.addEventListener('focusout', stop);
            });

            /* click: pop-up gallery of that room only */
            var modal = document.getElementById('roomModal');
            var box = document.getElementById('roomSlides');

            modal.addEventListener('show.bs.modal', function(e) {
                var r = ROOMS[e.relatedTarget.dataset.room];
                document.getElementById('roomModalTitle').textContent = r.name;
                box.textContent = '';

                r.photos.forEach(function(p, n) {
                    var item = document.createElement('div');
                    item.className = 'carousel-item' + (n === 0 ? ' active' : '');

                    var m;
                    if (p.type === 'video') {
                        m = document.createElement('video');
                        m.src = p.src;
                        m.controls = true;
                        m.playsInline = true;
                        m.preload = 'metadata';
                    } else {
                        m = document.createElement('img');
                        m.src = p.src;
                        m.alt = r.name + ' photo ' + (n + 1);
                    }
                    item.appendChild(m);
                    box.appendChild(item);
                });
            });

            /* stop videos when the slide changes or the pop-up closes */
            function pauseAll() {
                box.querySelectorAll('video').forEach(function(v) {
                    v.pause();
                });
            }
            modal.addEventListener('hidden.bs.modal', function() {
                pauseAll();
                box.textContent = '';
            });
            var car = document.getElementById('roomCarousel');
            if (car) car.addEventListener('slide.bs.carousel', pauseAll);
        })();
    </script>

    <script>
        (function() {
            var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            /* progress bar + header shrink */
            var bar = document.getElementById('progress');
            var hdr = document.querySelector('.site-header');
            var busy = false;

            function onScroll() {
                if (busy) {
                    return;
                }
                busy = true;
                requestAnimationFrame(function() {
                    var h = document.documentElement;
                    var max = h.scrollHeight - h.clientHeight;
                    bar.style.transform = 'scaleX(' + (max > 0 ? h.scrollTop / max : 0) + ')';
                    hdr.classList.toggle('scrolled', h.scrollTop > 40);
                    busy = false;
                });
            }
            window.addEventListener('scroll', onScroll, {
                passive: true
            });
            onScroll();

            if (reduce || !('IntersectionObserver' in window)) {
                return;
            }

            /* scroll reveal: elements that enter the screen together appear one after another */
            var targets = document.querySelectorAll(
                'main section:not(.hero) h2, main section:not(.hero) > .container > p.muted, ' +
                '.rc, .points .col, #gallery .ph, #hotelCarousel, .food-reel, .cc, .map, ' +
                '.f-top, .f-cols > div, .f-social, .f-note, .f-copy'
            );

            var io = new IntersectionObserver(function(entries) {
                var n = 0;
                entries.forEach(function(en) {
                    if (!en.isIntersecting) {
                        return;
                    }
                    var el = en.target;
                    var d = Math.min(n++, 8) * 80;
                    el.style.transitionDelay = d + 'ms';
                    el.classList.add('in');
                    io.unobserve(el);
                    // remove helper classes afterwards so hover effects work normally
                    setTimeout(function() {
                        el.classList.remove('reveal', 'in');
                        el.style.transitionDelay = '';
                    }, 900 + d);
                });
            }, {
                threshold: 0.12,
                rootMargin: '0px 0px -6% 0px'
            });

            targets.forEach(function(el) {
                el.classList.add('reveal');
                io.observe(el);
            });

            /* room count: counts up from 0 */
            var c = document.querySelector('.count b');
            if (c) {
                var to = parseInt(c.textContent, 10) || 0;
                c.textContent = '0';
                var cio = new IntersectionObserver(function(es) {
                    if (!es[0].isIntersecting) {
                        return;
                    }
                    cio.disconnect();
                    var t0 = performance.now();
                    (function step(t) {
                        var p = Math.min((t - t0) / 1400, 1);
                        c.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
                        if (p < 1) {
                            requestAnimationFrame(step);
                        }
                    })(t0);
                });
                cio.observe(c);
            }
        })();
    </script>

</body>

</html>
