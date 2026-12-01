<section class="min-h-[calc(100vh-4rem)] flex items-center pt-24 pb-16 relative">
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
            <!-- Left Column -->
            <div class="lg:col-span-7">
                <!-- Eyebrow -->
                <div class="flex items-center space-x-3 mb-6">
                    <span class="font-mono text-[11px] sm:text-xs tracking-[0.2em] uppercase text-[#D4AF37]">
                        01 // Security &amp; GRC Practitioner
                    </span>
                    <span class="h-px w-8 bg-[#D4AF37]/60"></span>
                </div>

                <!-- Main Name -->
                <h1 class="font-headline text-4xl sm:text-5xl lg:text-[3.5rem] font-bold text-zinc-100 tracking-tight leading-[1.1] mb-6">
                    {{ $name }}
                </h1>

                <!-- Lead Statement -->
                <p class="text-xl sm:text-2xl font-medium text-zinc-200 leading-snug mb-5 max-w-2xl">
                    Hybrid GRC &amp; Technical Practitioner specializing in
                    <span class="text-[#D4AF37]">ISO 27001 compliance</span> and
                    <span class="text-[#D4AF37]">Offensive Security</span> assessments.
                </p>

                <!-- Supporting Copy -->
                <p class="text-sm sm:text-base text-zinc-400 leading-relaxed mb-8 max-w-xl font-mono">
                    Engineered for mission-critical infrastructure oversight, enterprise security controls,
                    and resilient systems design. Bridging technical attack surface analysis with rigorous
                    compliance frameworks.
                </p>

                <!-- CTAs -->
                <div class="flex flex-wrap items-center gap-3.5 mb-8">
                    <a href="#lab"
                       class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#D4AF37] hover:bg-[#E2BE4B] text-[#121212] text-sm font-semibold transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D4AF37]">
                        <span>View Infrastructure</span>
                        <i data-lucide="server" class="w-4 h-4 ml-2.5" aria-hidden="true"></i>
                    </a>

                    <a href="#experience"
                       class="inline-flex items-center justify-center px-6 py-3 rounded-lg bg-[#1A1A1A] hover:bg-[#242424] border border-white/10 text-zinc-200 text-sm font-medium transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-zinc-500">
                        <span>View Experience</span>
                        <i data-lucide="arrow-down" class="w-4 h-4 ml-2 text-zinc-400" aria-hidden="true"></i>
                    </a>
                </div>

                <!-- Social Links -->
                <div class="flex flex-wrap items-center gap-6 font-mono text-xs text-zinc-400">
                    @if($email)
                        <a href="mailto:{{ $email }}" class="inline-flex items-center space-x-2 hover:text-[#D4AF37] transition-colors">
                            <i data-lucide="mail" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            <span>Email</span>
                        </a>
                    @endif
                    @if($linkedin)
                        <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-2 hover:text-[#D4AF37] transition-colors">
                            <i data-lucide="link" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            <span>LinkedIn</span>
                        </a>
                    @endif
                    @if($github)
                        <a href="{{ $github }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-2 hover:text-[#D4AF37] transition-colors">
                            <i data-lucide="code-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                            <span>GitHub</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Column: Dossier Card -->
            <div class="lg:col-span-5">
                <div class="bg-[#181818] border border-white/[0.08] rounded-xl p-5 sm:p-6 shadow-2xl max-w-md mx-auto lg:ml-auto">
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-mono text-[11px] tracking-[0.2em] uppercase text-zinc-400">
                            Dossier // {{ date('Y') }}
                        </span>
                        <span class="w-2 h-2 rounded-full bg-[#D4AF37] status-dot"></span>
                    </div>

                    <div class="rounded-lg overflow-hidden border border-white/[0.06] bg-[#121212] mb-5 aspect-[16/10]">
                        @if(file_exists(public_path('images/dossier-workspace.jpg')))
                            <img src="{{ asset('images/dossier-workspace.jpg') }}"
                                 alt="Security practitioner workspace"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-600 font-mono text-xs">
                                // INFRASTRUCTURE DOSSIER
                            </div>
                        @endif
                    </div>

                    <div class="space-y-2.5 font-mono text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">Focus Sector</span>
                            <span class="text-zinc-200">Cybersecurity &amp; Infrastructure</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">Frameworks</span>
                            <span class="text-zinc-200">ISO 27001 / NIST CSF</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-zinc-500">Lab Environment</span>
                            <span class="text-[#D4AF37]">Proxmox VE Cluster</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
