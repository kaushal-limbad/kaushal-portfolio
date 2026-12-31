<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaushal Limbad | WordPress & GoHighLevel Developer</title>
    <meta name="description" content="I'm Kaushal Limbad, a WordPress and GoHighLevel Developer with 4+ years of experience building responsive websites, WooCommerce stores, funnels and automation solutions.">
    <!-- Favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="/favicon.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon.png">
<link rel="shortcut icon" href="/favicon.ico">

<!-- Apple Touch Icon -->
<link rel="apple-touch-icon" sizes="180x180" href="/favicon.png">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.14.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.14.2/ScrollTrigger.min.js"></script>
    <script>
    window.gsapBoxesReady = false;
</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.6/ScrollMagic.min.js"></script>

<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <style type="text/tailwindcss">
        @theme {
        /* container width */
        --container-1320: 1320px;

        /* background color */
        --color-stark-darkness: #0A090D;
        --color-blue-charcoal: #222426;
        --color-purple: #D4AF6A;
        --color-dark-void: #141316;

        /* border radius */
        --radius-20: 20px;

        /* border color */
        --color-light-normal: #b3b6b933;
        --color-dark-normal: #222426;
        --color-mine-shaft-normal: #323232;


        /* box shdow */
        --shadow-normal: 0 6px 30px 0 #0000000a;

        /* font family */
        --font-kanit: "Kanit", sans-serif;
        --font-FontAwesome: "FontAwesome", sans-serif;

        /* gap */
        --spacing-20: 20px;


        /* animation */

        --animate-marquee-left: marqueeLeft 25s linear infinite;
    --animate-marquee-right: marqueeRight 25s linear infinite;

    @keyframes marqueeLeft {
        from {
            transform: translateX(0);
        }
        to {
            transform: translateX(-50%);
        }
    }

    @keyframes marqueeRight {
        from {
            transform: translateX(-50%);
        }
        to {
            transform: translateX(0);
        }
    }

        --animate-marquee-left2: marqueeLeft2 15s linear infinite;

        @keyframes marqueeLeft2 {
            0% {
                left: 0;
            }
            100% {
                left: -95%;
            }
        }



    }

    @custom-variant sm {
     @media (width > 0px) and (width <= 767px) {
        @slot;
     }
    }

    @custom-variant md {
    @media (width >= 768px) and (width <= 1024px) {
        @slot;
    }
}

    @custom-variant lg {
     @media (width > 1024px) and (width < 1280px) {
        @slot;
     }
    }

    #background-particles {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    z-index: 0;
    pointer-events: none;
    opacity: 0.2;
}

.marquee-wrapper {
    width: 100%;
    overflow: hidden;
}

.marquee-list {
    display: flex;
    width: max-content;
    flex-wrap: nowrap;
    will-change: transform;
}
</style>
</head>

<body class="bg-stark-darkness text-white font-kanit" >

    <script>
    gsap.set("body", {
        autoAlpha: 0
    });
</script>
    <div class="" id="background-particles"></div>

    <div class="main-continer relative">
        <header class="my-14 sm:my-8">
            <div class="max-w-1320 mx-auto px-3 lg:max-w-[960px]">
                <div
                    class="bg-blue-charcoal px-10 py-4 rounded-20 border border-light-normal shadow-normal flex justify-between gap-20 items-center sm:flex-wrap sm:gap-[0px]">
                    <div class="w-[120px]">
                        <a href="index.php"><img src="image/Kaushal-logo.png" alt=""></a>
                    </div>
                    <div class="header-menu-box sm:hidden">
                        <ul class="flex gap-[40px] text-base font-medium">
                            <li class=""><a href="index.php">Home</a></li>
                            <li class=""><a href="about.php">About</a></li>
                            <li class=""><a href="service.php">Service</a></li>
                            <li class=""><a href="project.php">Project</a></li>
                            <li class=""><a href="contact.php">Contact</a></li>
                        </ul>
                    </div>
                    <div class="sm:hidden">
                        <a href="" class="bg-purple px-6 py-3 block rounded-[50px] text-black font-medium">Let’s Talk</a>
                    </div>
                    <button id="menu-btn" class="hidden text-3xl font-FontAwesome sm:flex">
                        <span id="open-btn"><i class="fa-solid fa-bars"></i></span>
                        <span id="close-btn"><i class="fa-solid fa-xmark"></i></span>
                    </button>
                    <div class="w-[100%] hidden sm:flex flex-col gap-[40px]" id="mobile-menu">
                        <div class="header-menu-box sm:pt-5 border-t-1 border-light-normal sm:mt-5">
                        <ul class="flex gap-[40px] text-base font-medium flex-col text-center">
                            <li class=""><a href="index.php">Home</a></li>
                            <li class=""><a href="about.php">About</a></li>
                            <li class=""><a href="service.php">Service</a></li>
                            <li class=""><a href="project.php">Project</a></li>
                            <li class=""><a href="contact.php">Contact</a></li>
                        </ul>
                        </div>
                        <div class="">
                        <a href="contact.html" class="bg-purple px-6 py-3 block rounded-[50px] text-center text-black">Let’s Talk</a>
                        </div>
                    </div>
                </div>
            </div>
        </header>