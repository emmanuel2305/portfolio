<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Emmanuel N</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<body class="font-sans antialiased bg-[#0a0e27] text-white">
    
    <!-- Include Navbar Component -->
    <x-navbar />

    <!-- Three.js Background Canvas -->
    <canvas id="about-canvas" class="fixed inset-0 w-full h-full -z-10"></canvas>

    <!-- About Section -->
    <section class="min-h-screen pt-32 pb-20 px-4 sm:px-6 lg:px-8 relative">
        
        <div class="max-w-7xl mx-auto relative z-10">
            
            <!-- Header -->
            <div class="text-center mb-16 animate-fade-in">
                <h1 class="text-5xl md:text-6xl font-bold mb-4">
                    About <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">Me</span>
                </h1>
                <p class="text-xl text-gray-400">Get to know more about my journey and expertise</p>
            </div>

            <!-- Profile Card -->
            <div class="grid lg:grid-cols-3 gap-8 mb-16">
                <!-- Left Side - Profile Info -->
                <div class="lg:col-span-1">
                    <div class="profile-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 sticky top-32 hover:border-purple-500/30 transition-all duration-500">
                        <div class="text-center mb-6">
                            <div class="w-32 h-32 bg-gradient-to-br from-purple-500 to-pink-500 rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-2xl shadow-purple-500/50 hover:scale-110 transition-transform duration-500 cursor-pointer">
                                <span class="text-5xl font-bold">E</span>
                            </div>
                            <h2 class="text-2xl font-bold mb-2">Emmanuel N</h2>
                            <p class="text-gray-400 mb-4">Full Stack Developer</p>
                            <div class="flex items-center justify-center gap-2 text-sm text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Bengaluru, Karnataka
                            </div>
                        </div>

                        <div class="space-y-4">
                            <a href="mailto:emman30102004@gmail.com" class="contact-link flex items-center gap-3 p-3 bg-white/5 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105">
                                <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm">emman30102004@gmail.com</span>
                            </a>

                            <a href="tel:+918431477209" class="contact-link flex items-center gap-3 p-3 bg-white/5 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105">
                                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm">+91 8431477209</span>
                            </a>

                            <a href="https://www.linkedin.com/in/emmanuel2305" target="_blank" class="contact-link flex items-center gap-3 p-3 bg-white/5 rounded-2xl hover:bg-white/10 transition-all duration-300 hover:scale-105">
                                <div class="w-10 h-10 bg-pink-500/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                    </svg>
                                </div>
                                <span class="text-sm">linkedin.com/in/emmanuel2305</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Details -->
                <div class="lg:col-span-2 space-y-8">
                    
                    <!-- Summary -->
                    <div class="content-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 hover:border-purple-500/30 transition-all duration-500">
                        <h3 class="text-2xl font-bold mb-4 flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            About Me
                        </h3>
                        <p class="text-gray-300 leading-relaxed">
                            I'm a Full Stack Developer with expertise in building scalable, efficient, and user-focused applications. 
                            With a strong foundation in both frontend and backend development, I specialize in creating seamless 
                            digital experiences using modern technologies.
                        </p>
                    </div>

                    <!-- Technical Skills -->
                    <div class="content-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 hover:border-blue-500/30 transition-all duration-500">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                </svg>
                            </div>
                            Technical Skills
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <h4 class="font-semibold mb-3 text-purple-400">Full Stack Development</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">MERN Stack</span>
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">MongoDB</span>
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">Express.js</span>
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">React</span>
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">Node.js</span>
                                    <span class="skill-badge px-4 py-2 bg-purple-500/20 border border-purple-500/30 rounded-xl text-sm hover:bg-purple-500/30 transition-all cursor-pointer">Angular 16</span>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-semibold mb-3 text-blue-400">Backend Development</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span class="skill-badge px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-xl text-sm hover:bg-blue-500/30 transition-all cursor-pointer">Python</span>
                                    <span class="skill-badge px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-xl text-sm hover:bg-blue-500/30 transition-all cursor-pointer">PHP</span>
                                    <span class="skill-badge px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-xl text-sm hover:bg-blue-500/30 transition-all cursor-pointer">Laravel</span>
                                    <span class="skill-badge px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-xl text-sm hover:bg-blue-500/30 transition-all cursor-pointer">CodeIgniter</span>
                                    <span class="skill-badge px-4 py-2 bg-blue-500/20 border border-blue-500/30 rounded-xl text-sm hover:bg-blue-500/30 transition-all cursor-pointer">MySQL</span>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-semibold mb-3 text-pink-400">Programming Languages</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span class="skill-badge px-4 py-2 bg-pink-500/20 border border-pink-500/30 rounded-xl text-sm hover:bg-pink-500/30 transition-all cursor-pointer">C</span>
                                    <span class="skill-badge px-4 py-2 bg-pink-500/20 border border-pink-500/30 rounded-xl text-sm hover:bg-pink-500/30 transition-all cursor-pointer">C++ (Basic)</span>
                                    <span class="skill-badge px-4 py-2 bg-pink-500/20 border border-pink-500/30 rounded-xl text-sm hover:bg-pink-500/30 transition-all cursor-pointer">Java (Basic)</span>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-semibold mb-3 text-green-400">Tools & Technologies</h4>
                                <div class="flex flex-wrap gap-2">
                                    <span class="skill-badge px-4 py-2 bg-green-500/20 border border-green-500/30 rounded-xl text-sm hover:bg-green-500/30 transition-all cursor-pointer">Git</span>
                                    <span class="skill-badge px-4 py-2 bg-green-500/20 border border-green-500/30 rounded-xl text-sm hover:bg-green-500/30 transition-all cursor-pointer">Figma</span>
                                    <span class="skill-badge px-4 py-2 bg-green-500/20 border border-green-500/30 rounded-xl text-sm hover:bg-green-500/30 transition-all cursor-pointer">WordPress</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Experience -->
                    <div class="content-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 hover:border-green-500/30 transition-all duration-500">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-blue-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            Experience
                        </h3>

                        <div class="space-y-6">
                            <!-- Experience 1 -->
                            <div class="experience-item relative pl-8 border-l-2 border-purple-500/30 hover:border-purple-500 transition-colors duration-300">
                                <div class="absolute -left-2 top-0 w-4 h-4 bg-purple-500 rounded-full"></div>
                                <div>
                                    <h4 class="font-bold text-lg">Full-stack Developer</h4>
                                    <p class="text-purple-400 font-semibold">EchoPx Technologies</p>
                                    <p class="text-sm text-gray-400 mb-2">July 2024 - Present (5 months) • Bangalore</p>
                                    <p class="text-gray-300">Building and maintaining full-stack applications with modern technologies.</p>
                                </div>
                            </div>

                            <!-- Experience 2 -->
                            <div class="experience-item relative pl-8 border-l-2 border-blue-500/30 hover:border-blue-500 transition-colors duration-300">
                                <div class="absolute -left-2 top-0 w-4 h-4 bg-blue-500 rounded-full"></div>
                                <div>
                                    <h4 class="font-bold text-lg">Python Developer</h4>
                                    <p class="text-blue-400 font-semibold">EchoPx Technologies</p>
                                    <p class="text-sm text-gray-400 mb-2">June 2024 - July 2024 (2 months) • Bengaluru</p>
                                    <p class="text-gray-300">Learned Python development and worked with automation projects and AI tools.</p>
                                </div>
                            </div>

                            <!-- Experience 3 -->
                            <div class="experience-item relative pl-8 border-l-2 border-pink-500/30 hover:border-pink-500 transition-colors duration-300">
                                <div class="absolute -left-2 top-0 w-4 h-4 bg-pink-500 rounded-full"></div>
                                <div>
                                    <h4 class="font-bold text-lg">Web Developer</h4>
                                    <p class="text-pink-400 font-semibold">Kristu Jayanti Software Development Centre</p>
                                    <p class="text-sm text-gray-400 mb-2">June 2024 - July 2024 (2 months)</p>
                                    <p class="text-gray-300">Developed web applications and contributed to college projects.</p>
                                </div>
                            </div>

                            <!-- Experience 4 -->
                            <div class="experience-item relative pl-8 hover:border-green-500 transition-colors duration-300">
                                <div class="absolute -left-2 top-0 w-4 h-4 bg-green-500 rounded-full"></div>
                                <div>
                                    <h4 class="font-bold text-lg">Intern</h4>
                                    <p class="text-green-400 font-semibold">InternPe</p>
                                    <p class="text-sm text-gray-400 mb-2">January 2024 - February 2024 (2 months) • India</p>
                                    <p class="text-gray-300">Gained practical experience in web development and software engineering.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="content-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 hover:border-yellow-500/30 transition-all duration-500">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path>
                                </svg>
                            </div>
                            Education
                        </h3>

                        <div class="space-y-6">
                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors">
                                <h4 class="font-bold text-lg">Bachelor of Science - Computer Science</h4>
                                <p class="text-yellow-400 font-semibold">Kristu Jayanti College Autonomous</p>
                                <p class="text-sm text-gray-400">August 2022 - April 2025</p>
                            </div>

                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-colors">
                                <h4 class="font-bold text-lg">PU - Computer Science</h4>
                                <p class="text-orange-400 font-semibold">Sri Jagadguru Renukacharya PU College</p>
                                <p class="text-sm text-gray-400">July 2020 - February 2021</p>
                            </div>
                        </div>
                    </div>

                    <!-- Languages -->
                    <div class="content-card bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl p-8 hover:border-indigo-500/30 transition-all duration-500">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"></path>
                                </svg>
                            </div>
                            Languages
                        </h3>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-all hover:scale-105 cursor-pointer">
                                <p class="font-semibold">Tamil</p>
                                <p class="text-sm text-gray-400">Native</p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-all hover:scale-105 cursor-pointer">
                                <p class="font-semibold">English</p>
                                <p class="text-sm text-gray-400">Professional</p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-all hover:scale-105 cursor-pointer">
                                <p class="font-semibold">Kannada</p>
                                <p class="text-sm text-gray-400">Professional</p>
                            </div>
                            <div class="p-4 bg-white/5 rounded-2xl hover:bg-white/10 transition-all hover:scale-105 cursor-pointer">
                                <p class="font-semibold">Hindi</p>
                                <p class="text-sm text-gray-400">Limited Working</p>
                            </div>
                        </div>
                    </div>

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

        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }

        #about-canvas {
            opacity: 0.3;
        }
    </style>

    <script>
        // Three.js Scene Setup for About Page
        const canvas = document.getElementById('about-canvas');
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
        
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        camera.position.z = 30;

        // Create floating network nodes
        const nodes = [];
        const nodeGeometry = new THREE.SphereGeometry(0.3, 16, 16);
        const colors = [0x9d5ceb, 0xeb5c9d, 0x5c9deb, 0x5ceb9d];

        for (let i = 0; i < 50; i++) {
            const material = new THREE.MeshBasicMaterial({ 
                color: colors[Math.floor(Math.random() * colors.length)],
                transparent: true,
                opacity: 0.6
            });
            const node = new THREE.Mesh(nodeGeometry, material);
            
            node.position.set(
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 50,
                (Math.random() - 0.5) * 30
            );
            
            node.userData.velocity = {
                x: (Math.random() - 0.5) * 0.02,
                y: (Math.random() - 0.5) * 0.02,
                z: (Math.random() - 0.5) * 0.02
            };
            
            scene.add(node);
            nodes.push(node);
        }

        // Create connections between close nodes
        const lineMaterial = new THREE.LineBasicMaterial({ 
            color: 0x9d5ceb, 
            transparent: true, 
            opacity: 0.15 
        });

        // Mouse movement
        let mouseX = 0;
        let mouseY = 0;

        document.addEventListener('mousemove', (event) => {
            mouseX = (event.clientX / window.innerWidth) * 2 - 1;
            mouseY = -(event.clientY / window.innerHeight) * 2 + 1;
        });

        // Scroll effect
        let scrollY = 0;
        window.addEventListener('scroll', () => {
            scrollY = window.scrollY;
        });

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);

            // Move nodes
            nodes.forEach(node => {
                node.position.x += node.userData.velocity.x;
                node.position.y += node.userData.velocity.y;
                node.position.z += node.userData.velocity.z;

                // Boundary check
                if (Math.abs(node.position.x) > 25) node.userData.velocity.x *= -1;
                if (Math.abs(node.position.y) > 25) node.userData.velocity.y *= -1;
                if (Math.abs(node.position.z) > 15) node.userData.velocity.z *= -1;
            });

            // Draw connections
            const lines = scene.children.filter(child => child.type === 'Line');
            lines.forEach(line => scene.remove(line));

            for (let i = 0; i < nodes.length; i++) {
                for (let j = i + 1; j < nodes.length; j++) {
                                        const dx = nodes[i].position.x - nodes[j].position.x;
                    const dy = nodes[i].position.y - nodes[j].position.y;
                    const dz = nodes[i].position.z - nodes[j].position.z;
                    const distance = Math.sqrt(dx * dx + dy * dy + dz * dz);

                    if (distance < 6) {
                        const geometry = new THREE.BufferGeometry().setFromPoints([
                            nodes[i].position,
                            nodes[j].position
                        ]);
                        const line = new THREE.Line(geometry, lineMaterial);
                        scene.add(line);
                    }
                }
            }

            // Subtle camera motion with mouse and scroll
            camera.position.x += (mouseX * 5 - camera.position.x) * 0.05;
            camera.position.y += (-mouseY * 5 - camera.position.y) * 0.05;
            camera.position.z = 30 + scrollY * 0.01;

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
    </script>

</body>
</html>
