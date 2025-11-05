<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emmanuel N - Full Stack Developer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<body class="font-sans antialiased bg-[#0a0e27] text-white overflow-x-hidden">
    
    <!-- Include Navbar Component -->
    <x-navbar />

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <!-- Three.js Canvas -->
        <canvas id="three-canvas" class="absolute inset-0 w-full h-full"></canvas>

        <!-- Grid Pattern Overlay -->
        <div class="absolute inset-0 bg-[linear-gradient(rgba(255,255,255,0.01)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.01)_1px,transparent_1px)] bg-[size:100px_100px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="text-center space-y-8">
                
                <!-- Greeting Badge -->
                <div class="inline-flex items-center gap-2 px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full text-sm font-medium animate-fade-in">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Available for opportunities
                </div>

                <!-- Main Heading -->
                <div class="space-y-4 animate-fade-in-up">
                    <h1 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-bold leading-tight">
                        Hi, I'm <span class="bg-gradient-to-r from-purple-400 via-pink-400 to-blue-400 bg-clip-text text-transparent animate-gradient">Emmanuel</span>
                    </h1>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-semibold text-gray-300">
                        Full Stack Developer
                    </h2>
                </div>

                <!-- Description -->
                <p class="text-lg md:text-xl text-gray-400 max-w-3xl mx-auto leading-relaxed animate-fade-in-up animation-delay-200">
                    Crafting scalable, efficient, and user-focused applications with 
                    <span class="text-purple-400 font-semibold">Python</span>, 
                    <span class="text-blue-400 font-semibold">MERN Stack</span>, 
                    <span class="text-pink-400 font-semibold">Angular 16</span>, and 
                    <span class="text-green-400 font-semibold">PHP Frameworks</span>.
                </p>

                <!-- Tech Stack Icons -->
                <div class="flex flex-wrap justify-center gap-4 pt-8 animate-fade-in-up animation-delay-400">
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">React</span>
                    </div>
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">Node.js</span>
                    </div>
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">Python</span>
                    </div>
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">Angular</span>
                    </div>
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">Laravel</span>
                    </div>
                    <div class="tech-badge px-6 py-3 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105 cursor-pointer">
                        <span class="font-semibold">MongoDB</span>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap justify-center gap-4 pt-8 animate-fade-in-up animation-delay-600">
                    <a href="/projects" class="group px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full font-semibold hover:shadow-2xl hover:shadow-purple-500/50 transform hover:scale-105 transition-all duration-300 flex items-center gap-2">
                        View My Work
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="/about" class="px-8 py-4 bg-white/5 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/10 transition-all duration-300 hover:scale-105">
                        About Me
                    </a>
                    <a href="/contact" class="px-8 py-4 bg-white/5 backdrop-blur-sm border border-white/20 rounded-full font-semibold hover:bg-white/10 transition-all duration-300 hover:scale-105">
                        Get in Touch
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex justify-center gap-6 pt-12 animate-fade-in-up animation-delay-800">
                    <a href="https://www.linkedin.com/in/emmanuel2305" target="_blank" class="social-icon w-12 h-12 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full flex items-center justify-center hover:bg-white/10 hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </a>
                    <a href="mailto:emman30102004@gmail.com" class="social-icon w-12 h-12 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full flex items-center justify-center hover:bg-white/10 hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </a>
                    <a href="tel:+918431477209" class="social-icon w-12 h-12 bg-white/5 backdrop-blur-sm border border-white/10 rounded-full flex items-center justify-center hover:bg-white/10 hover:scale-110 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                    </a>
                </div>

                <!-- Scroll Indicator -->
                <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }

        .animate-fade-in-up {
            animation: fade-in-up 1s ease-out;
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }

        .animation-delay-200 {
            animation-delay: 0.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .animation-delay-400 {
            animation-delay: 0.4s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .animation-delay-600 {
            animation-delay: 0.6s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .animation-delay-800 {
            animation-delay: 0.8s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        #three-canvas {
            opacity: 0.6;
        }
    </style>

    <script>
        // Three.js Scene Setup
        const canvas = document.getElementById('three-canvas');
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
        
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        camera.position.z = 50;

        // Create particles
        const particlesGeometry = new THREE.BufferGeometry();
        const particlesCount = 1000;
        const posArray = new Float32Array(particlesCount * 3);
        const colorArray = new Float32Array(particlesCount * 3);

        const colors = [
            { r: 0.59, g: 0.39, b: 0.93 }, // Purple
            { r: 0.93, g: 0.39, b: 0.78 }, // Pink
            { r: 0.39, g: 0.71, b: 0.93 }, // Blue
        ];

        for(let i = 0; i < particlesCount * 3; i += 3) {
            posArray[i] = (Math.random() - 0.5) * 100;
            posArray[i + 1] = (Math.random() - 0.5) * 100;
            posArray[i + 2] = (Math.random() - 0.5) * 100;

            const color = colors[Math.floor(Math.random() * colors.length)];
            colorArray[i] = color.r;
            colorArray[i + 1] = color.g;
            colorArray[i + 2] = color.b;
        }

        particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
        particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colorArray, 3));

        const particlesMaterial = new THREE.PointsMaterial({
            size: 0.3,
            vertexColors: true,
            transparent: true,
            opacity: 0.8,
            blending: THREE.AdditiveBlending
        });

        const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
        scene.add(particlesMesh);

        // Create geometric shapes
        const geometries = [];
        const materials = [
            new THREE.MeshBasicMaterial({ color: 0x9d5ceb, wireframe: true, transparent: true, opacity: 0.3 }),
            new THREE.MeshBasicMaterial({ color: 0xeb5c9d, wireframe: true, transparent: true, opacity: 0.3 }),
            new THREE.MeshBasicMaterial({ color: 0x5c9deb, wireframe: true, transparent: true, opacity: 0.3 }),
        ];

        // Torus
        const torusGeometry = new THREE.TorusGeometry(10, 3, 16, 100);
        const torus = new THREE.Mesh(torusGeometry, materials[0]);
        torus.position.set(-20, 10, -20);
        scene.add(torus);
        geometries.push(torus);

        // Icosahedron
        const icoGeometry = new THREE.IcosahedronGeometry(8, 0);
        const icosahedron = new THREE.Mesh(icoGeometry, materials[1]);
        icosahedron.position.set(25, -15, -30);
        scene.add(icosahedron);
        geometries.push(icosahedron);

        // Octahedron
        const octaGeometry = new THREE.OctahedronGeometry(7, 0);
        const octahedron = new THREE.Mesh(octaGeometry, materials[2]);
        octahedron.position.set(-30, -20, -25);
        scene.add(octahedron);
        geometries.push(octahedron);

        // Mouse movement
        let mouseX = 0;
        let mouseY = 0;

        document.addEventListener('mousemove', (event) => {
            mouseX = (event.clientX / window.innerWidth) * 2 - 1;
            mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
        });

        // Animation loop
        let clock = new THREE.Clock();

        function animate() {
            requestAnimationFrame(animate);
            
            const elapsedTime = clock.getElapsedTime();

            // Rotate particles
            particlesMesh.rotation.y = elapsedTime * 0.05;
            particlesMesh.rotation.x = elapsedTime * 0.03;

            // Rotate geometries
            geometries.forEach((geo, index) => {
                geo.rotation.x = elapsedTime * (0.3 + index * 0.1);
                geo.rotation.y = elapsedTime * (0.2 + index * 0.1);
            });

            // Mouse interaction
            camera.position.x += (mouseX * 5 - camera.position.x) * 0.05;
            camera.position.y += (mouseY * 5 - camera.position.y) * 0.05;
            camera.lookAt(scene.position);

            renderer.render(scene, camera);
        }

        animate();

        // Handle window resize
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        // Add interaction effects on hover
        const techBadges = document.querySelectorAll('.tech-badge');
        techBadges.forEach(badge => {
            badge.addEventListener('mouseenter', () => {
                particlesMaterial.size = 0.5;
            });
            badge.addEventListener('mouseleave', () => {
                particlesMaterial.size = 0.3;
            });
        });

        const socialIcons = document.querySelectorAll('.social-icon');
        socialIcons.forEach(icon => {
            icon.addEventListener('mouseenter', () => {
                geometries.forEach(geo => {
                    geo.material.opacity = 0.6;
                });
            });
            icon.addEventListener('mouseleave', () => {
                geometries.forEach(geo => {
                    geo.material.opacity = 0.3;
                });
            });
        });
    </script>
</body>
</html>