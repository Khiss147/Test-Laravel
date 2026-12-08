
<section id="home" class="relative min-h-[85vh] overflow-hidden bg-slate-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2 lg:px-12">

        <!-- Left: Introduction -->
        <div class="space-y-7">

            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-400">
                Welcome to my portfolio
            </p>

            <div class="space-y-3">
                <h1 class="text-4xl font-bold leading-tight sm:text-5xl lg:text-6xl">
                    Hi, I'm
                    <span class="text-cyan-400">Jigme Choda</span>
                </h1>

                <h2 class="text-2xl font-semibold text-slate-300 sm:text-3xl">
                    Software Developer
                </h2>
            </div>

            <p class="max-w-xl text-base leading-8 text-slate-400">
                I am an Information Technology graduate passionate about
                building modern, user-friendly web applications. I enjoy
                solving problems, learning new technologies and turning
                ideas into practical digital solutions.
            </p>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-4">
                <a href="#projects"
                   class="rounded-lg bg-cyan-500 px-7 py-3 font-semibold
                          text-slate-950 transition hover:bg-cyan-400">
                    View My Projects
                </a>

                <a href="{{ asset('files/resume.pdf') }}"
                   target="_blank"
                   class="rounded-lg border border-slate-600 px-7 py-3
                          font-semibold transition hover:border-cyan-400
                          hover:text-cyan-400">
                    Download CV
                </a>
            </div>

            <!-- Social Links -->
            <div class="flex items-center gap-6 pt-4 text-sm text-slate-400">

                <a href="https://github.com/Khiss147"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="transition hover:text-cyan-400">
                    GitHub
                </a>

                <a href="https://linkedin.com/in/Khiss147"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="transition hover:text-cyan-400">
                    LinkedIn
                </a>

                <a href="mailto:chodajkhiss@gmail.com"
                   class="transition hover:text-cyan-400">
                    Email
                </a>

            </div>
        </div>

        <!-- Right: Profile Visual -->
        <div class="flex justify-center md:justify-end">

            <div class="relative flex h-72 w-72 items-center justify-center
                        rounded-full border border-cyan-400/30
                        bg-gradient-to-br from-cyan-500/20
                        via-slate-900 to-slate-950
                        shadow-2xl shadow-cyan-500/10
                        sm:h-96 sm:w-96">

                <div class="absolute inset-5 rounded-full border
                            border-dashed border-cyan-400/30"></div>

                <div class="text-center">
                    <span class="block text-7xl font-bold tracking-wider
                                 text-cyan-400 sm:text-8xl">
                        JC
                    </span>

                    <span class="mt-3 block text-sm tracking-[0.3em]
                                 text-slate-400">
                        DEVELOPER
                    </span>
                </div>

                <div class="absolute -right-3 top-16 rounded-lg
                            border border-slate-700 bg-slate-900
                            px-4 py-3 text-sm text-cyan-400 shadow-xl">
                    PHP & Laravel
                </div>

                <div class="absolute -bottom-3 -left-3 rounded-lg
                            border border-slate-700 bg-slate-900
                            px-4 py-3 text-sm text-cyan-400 shadow-xl">
                    Web Development
                </div>

            </div>
        </div>

    </div>
</section>
