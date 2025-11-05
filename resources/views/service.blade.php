<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Request - Emmanuel N</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<body class="font-sans antialiased bg-[#0a0e27] text-white relative overflow-x-hidden">

    <!-- ✅ Toast Messages -->
    @if (session('success'))
        <div id="toast-success" class="fixed top-6 right-6 z-50 flex items-center w-auto max-w-xs p-4 text-white bg-green-600 rounded-2xl shadow-lg transition-transform transform animate-fade-in-down">
            <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @elseif ($errors->any())
        <div id="toast-error" class="fixed top-6 right-6 z-50 flex items-center w-auto max-w-xs p-4 text-white bg-red-600 rounded-2xl shadow-lg transition-transform transform animate-fade-in-down">
            <svg class="w-5 h-5 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <x-navbar />

    <!-- Background -->
    <canvas id="service-canvas" class="fixed inset-0 w-full h-full -z-10"></canvas>

    <!-- Service Section -->
    <section class="min-h-screen pt-32 pb-20 px-4 sm:px-6 lg:px-8 relative">
        <div class="max-w-5xl mx-auto relative z-10">

            <!-- Header -->
            <div class="text-center mb-14 animate-fade-in">
                <h1 class="text-5xl font-bold mb-3">
                    <span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">Service Request</span>
                </h1>
                <p class="text-gray-400 text-lg">Submit your project or startup idea — let’s bring it to life!</p>
            </div>

            <!-- Form -->
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl p-8 shadow-lg hover:border-blue-500/30 transition-all duration-500">
                <form method="POST" action="{{ route('services.store') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- Service Type -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Service Type</label>
                        <select name="service_type" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-blue-400 focus:ring-0">
                            <option value="student_project">Student Project</option>
                            <option value="startup_coding">Startup Coding</option>
                        </select>
                    </div>

                    <!-- Project Info -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Project Name</label>
                            <input type="text" name="project_name" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-blue-400 focus:ring-0" placeholder="Enter project title" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Complexity</label>
                            <select name="complexity" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-purple-400 focus:ring-0">
                                <option value="simple">Simple</option>
                                <option value="moderate" selected>Moderate</option>
                                <option value="complex">Complex</option>
                            </select>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Project Description</label>
                        <textarea name="project_description" rows="4" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-blue-400 focus:ring-0" placeholder="Describe your project idea in detail..."></textarea>
                    </div>

                    <!-- Tech Stack -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Tech Stack (comma-separated)</label>
                        <input type="text" name="tech_stack" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-pink-400 focus:ring-0" placeholder="e.g. Angular, Laravel, MongoDB">
                    </div>

                    <!-- Timeline -->
                    <div class="grid md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Timeline</label>
                            <select name="timeline" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-yellow-400 focus:ring-0">
                                <option value="1-2_weeks">1-2 Weeks</option>
                                <option value="2-4_weeks">2-4 Weeks</option>
                                <option value="1-2_months">1-2 Months</option>
                                <option value="2-3_months">2-3 Months</option>
                                <option value="3+_months">3+ Months</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Preferred Start Date</label>
                            <input type="date" name="preferred_start_date" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-green-400 focus:ring-0">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Deadline</label>
                            <input type="date" name="deadline" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-red-400 focus:ring-0">
                        </div>
                    </div>

                    <!-- Budget & Contact -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Budget Range</label>
                            <select name="budget_range" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-green-400 focus:ring-0">
                                <option value="under_10k">Under ₹10K</option>
                                <option value="10k-25k">₹10K - ₹25K</option>
                                <option value="25k-50k">₹25K - ₹50K</option>
                                <option value="50k-100k">₹50K - ₹1L</option>
                                <option value="100k+">₹1L+</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Contact Phone</label>
                            <input type="text" name="contact_phone" maxlength="15" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-green-400 focus:ring-0" placeholder="+91 XXXXXXXX" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Contact Email</label>
                        <input type="email" name="contact_email" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-blue-400 focus:ring-0" placeholder="example@email.com" required>
                    </div>

                    <!-- Additional Info -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Additional Info</label>
                        <textarea name="additional_info" rows="3" class="w-full p-3 rounded-xl bg-white/10 border border-white/20 focus:border-purple-400 focus:ring-0" placeholder="Any other details you'd like to mention..."></textarea>
                    </div>

                    <!-- Attachments -->
                    <div>
                        <label class="block text-sm font-semibold mb-2">Attachments (optional)</label>
                        <input type="file" name="attachments[]" multiple class="block w-full text-sm text-gray-300 bg-white/10 border border-white/20 rounded-xl p-2 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-500/30 hover:file:bg-blue-600/30 transition">
                    </div>

                    <!-- Submit -->
                    <div class="text-center">
                        <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl font-semibold hover:scale-105 transition-transform duration-300">
                            Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        // fade toast
        const toast = document.querySelector('#toast-success') || document.querySelector('#toast-error');
        if (toast) {
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-[-10px]');
                setTimeout(() => toast.remove(), 500);
            }, 4000);
        }

        // particles bg
        const canvas = document.getElementById("service-canvas");
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth/window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ canvas, alpha: true });
        renderer.setSize(window.innerWidth, window.innerHeight);
        const geometry = new THREE.BufferGeometry();
        const particles = 4000;
        const positions = new Float32Array(particles * 3);
        for (let i = 0; i < particles * 3; i++) positions[i] = (Math.random() - 0.5) * 500;
        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        const material = new THREE.PointsMaterial({ color: 0x6B46C1, size: 1 });
        const points = new THREE.Points(geometry, material);
        scene.add(points);
        camera.position.z = 100;
        function animate() {
            requestAnimationFrame(animate);
            points.rotation.x += 0.0003;
            points.rotation.y += 0.0005;
            renderer.render(scene, camera);
        }
        animate();
    </script>

    <style>
        @keyframes fade-in-down {
            0% { opacity: 0; transform: translateY(-10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-down { animation: fade-in-down 0.4s ease-out; }
    </style>

</body>
</html>
