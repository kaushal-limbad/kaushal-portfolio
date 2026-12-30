        <footer class="py-8 mt-6">
            <div class="max-w-1320 mx-auto px-3 lg:max-w-[960px]">
                <div class="flex justify-between gap-20 sm:flex-col">
                    <div>
                        <h5 class="text-lg font-medium md:text-[16px] sm:text-center sm:text-sm">Copyright © 2026 <span class="text-purple">Kaushal</span> - All Rights Reserved</h5>
                    </div>

                    <div class="flex gap-[50px] md:gap-[30px] sm:gap-[15px] sm:justify-center sm:text-sm">
                        <a href="index.php" class="text-base">Home</a>
                        <a href="about.php" class="text-base">About</a>
                        <a href="service.php" class="text-base">Service</a>
                        <a href="project.php" class="text-base">Project</a>
                        <a href="contact.php" class="text-base">Contact</a>
                    </div>
                </div>
            </div>
        </footer>

    </div>





    <script>
        const openBtn = document.getElementById("open-btn");
        const closeBtn = document.getElementById("close-btn");
        const mobileMenu = document.getElementById("mobile-menu");

        // Default state when page loads
        closeBtn.classList.add("hidden");
        openBtn.classList.remove("hidden");

        mobileMenu.style.height = "0px";
        mobileMenu.style.overflow = "hidden";
        mobileMenu.style.transition = "height 0.3s ease";

        // Open menu
        openBtn.addEventListener("click", () => {
            openBtn.classList.add("hidden");
            closeBtn.classList.remove("hidden");

            mobileMenu.style.height = mobileMenu.scrollHeight + "px";
        });

        // Close menu
        closeBtn.addEventListener("click", () => {
            closeBtn.classList.add("hidden");
            openBtn.classList.remove("hidden");

            mobileMenu.style.height = "0px";
        });
    </script>

        <script>

        particlesJS("background-particles", {
            "particles": {
                "number": {
                    "value": 290,
                    "density": {
                        "enable": true,
                        "value_area": 800
                    }
                },
                "color": {
                    "value": "#ffffff"
                },
                "shape": {
                    "type": "triangle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    },
                    "polygon": {
                        "nb_sides": 10
                    },
                    "image": {
                        "src": "img/github.svg",
                        "width": 100,
                        "height": 100
                    }
                },
                "opacity": {
                    "value": 0.5,
                    "random": false,
                    "anim": {
                        "enable": false,
                        "speed": 1,
                        "opacity_min": 0.1,
                        "sync": false
                    }
                },
                "size": {
                    "value": 3,
                    "random": true,
                    "anim": {
                        "enable": false,
                        "speed": 40,
                        "size_min": 0.1,
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#ffffff",
                    "opacity": 0.4,
                    "width": 1
                },
                "move": {
                    "enable": true,
                    "speed": 6,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "out",
                    "bounce": true,
                    "attract": {
                        "enable": false,
                        "rotateX": 600,
                        "rotateY": 1200
                    }
                }
            },
            "interactivity": {
                "detect_on": "window",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "repulse"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    },
                    "resize": true
                },
                "modes": {
                    "grab": {
                        "distance": 140,
                        "line_linked": {
                            "opacity": 1
                        }
                    },
                    "bubble": {
                        "distance": 400,
                        "size": 100,
                        "duration": 2,
                        "opacity": 8,
                        "speed": 3
                    },
                    "repulse": {
                        "distance": 100,
                        "duration": 0.4
                    },
                    "push": {
                        "particles_nb": 4
                    },
                    "remove": {
                        "particles_nb": 2
                    }
                }
            },
            "retina_detect": true
        });




    </script>


<script>
    gsap.registerPlugin(ScrollTrigger);

    const boxes = gsap.utils.toArray(".box-out");

    // Set initial animation state
    gsap.set(boxes, {
        y: -100,
        scale: 0.6,
        opacity: 0
    });

    // Create individual scroll animations
    boxes.forEach((box) => {

        gsap.to(box, {
            y: 0,
            scale: 1,
            opacity: 1,
            duration: 2,
            ease: "power3.out",

            scrollTrigger: {
                trigger: box,
                start: "top 85%",
                toggleActions: "play none none none"
            }
        });

    });

    // Show page after GSAP initialization
    gsap.set("body", {
        autoAlpha: 1
    });

    ScrollTrigger.refresh();
</script>

<script>
    emailjs.init({
    publicKey: "MvH-9RMPO6RpMRera",
});

document.getElementById("contact-form")
.addEventListener("submit", function(event) {

    event.preventDefault();

    emailjs.sendForm(
        "service_o06ic9c",
        "template_8klaomt",
        this
    ).then(() => {
        alert("Message sent successfully!");
        this.reset();
    }).catch((error) => {
        alert("Failed to send message.");
        console.error(error);
    });

});
</script>

<script src="js/include.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@5/dist/email.min.js"></script>



</body>

</html>