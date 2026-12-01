<x-layouts.app>
    @include('partials.jsonld-person', ['owner' => $owner])

    {{-- Hero Section --}}
    <livewire:hero-section />
    
    {{-- About Section --}}
    <section id="about" class="py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="terminal-text font-mono text-sm mb-4 block">
                    <span class="text-zinc-500">$</span> cat /home/beni/about.md
                </span>
                <h2 class="font-headline text-3xl md:text-4xl font-bold text-white mb-4">
                    About Me
                </h2>
            </div>
            
            <div class="glass-card p-8">
                <div class="prose prose-invert max-w-none">
                    <div class="text-zinc-300 text-lg leading-relaxed mb-6">
                        {!! Purifier::clean($owner->summary ?? 'I\'m a <span class="text-[#D4AF37] font-semibold">Hybrid GRC & Technical Practitioner</span> with expertise bridging the gap between compliance frameworks and hands-on security testing.') !!}
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                        <div class="glass-card p-4">
                            <div class="flex items-center space-x-3 mb-3">
                                <i data-lucide="shield" class="w-5 h-5 text-[#D4AF37]"></i>
                                <h3 class="font-headline text-lg font-semibold text-white">GRC Expertise</h3>
                            </div>
                            <ul class="text-zinc-400 text-sm space-y-2">
                                @if($owner->about_grc_list)
                                    @foreach($owner->about_grc_list as $item)
                                        <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#D4AF37]"></i>{{ $item }}</li>
                                    @endforeach
                                @else
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#D4AF37]"></i>ISO 27001 Implementation</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#D4AF37]"></i>ICT Risk Assessment</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#D4AF37]"></i>Security Policy Development</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#D4AF37]"></i>Vendor Risk Management</li>
                                @endif
                            </ul>
                        </div>
                        
                        <div class="glass-card p-4">
                            <div class="flex items-center space-x-3 mb-3">
                                <i data-lucide="terminal" class="w-5 h-5 text-[#F59E0B]"></i>
                                <h3 class="font-headline text-lg font-semibold text-white">Technical Skills</h3>
                            </div>
                            <ul class="text-zinc-400 text-sm space-y-2">
                                @if($owner->about_tech_list)
                                    @foreach($owner->about_tech_list as $item)
                                        <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#F59E0B]"></i>{{ $item }}</li>
                                    @endforeach
                                @else
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#F59E0B]"></i>Penetration Testing</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#F59E0B]"></i>SIEM Implementation</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#F59E0B]"></i>Infrastructure Automation</li>
                                    <li class="flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2 text-[#F59E0B]"></i>Container Security</li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    {{-- Server Status / Home Lab Section --}}
    <livewire:server-status />
    
    {{-- Experience Timeline --}}
    <livewire:experience-timeline />
    
    {{-- Skills Section --}}
    <livewire:skills-section />

    {{-- Cybersecurity Training Badges --}}
    <livewire:cybersec-badges />

    {{-- Professional Certifications --}}
    <livewire:certificates-section />

    {{-- GitHub Contributions --}}
    <livewire:github-contributions />
    
    {{-- Projects Grid --}}
    <livewire:projects-grid />

    {{-- Contact Form --}}
    <livewire:contact-form />
</x-layouts.app>
