
<section id="contact" class="bg-slate-950 px-6 py-20">
    <div class="mx-auto max-w-7xl">

        <!-- Section heading -->
        <div class="mb-14 text-center">
            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-cyan-400">
                Get In Touch
            </p>

            <h2 class="text-3xl font-bold text-white md:text-4xl">
                Contact Me
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-slate-400">
                Have a project idea, an opportunity, or just want to connect?
                Feel free to get in touch.
            </p>
        </div>

        <!-- Contact content -->
        <div class="grid gap-12 md:grid-cols-2">

            <!-- Contact information -->
            <div>
                <h3 class="mb-5 text-2xl font-semibold text-white">
                    Let's talk about your project
                </h3>

                <p class="mb-8 leading-relaxed text-slate-400">
                    I am always interested in learning about new projects,
                    collaborating with others, and exploring opportunities
                    to develop my skills.
                </p>

                <div class="space-y-6">

                    <!-- Email -->
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-xl text-cyan-400">
                            @
                        </div>

                        <div>
                            <h4 class="font-semibold text-white">Email</h4>
                            <a href="mailto:your.email@example.com"
                               class="text-slate-400 transition hover:text-cyan-400">
                                your.email@example.com
                            </a>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-xl text-cyan-400">
                            📍
                        </div>

                        <div>
                            <h4 class="font-semibold text-white">Location</h4>
                            <p class="text-slate-400">Your City, Your Country</p>
                        </div>
                    </div>

                    <!-- Availability -->
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-xl text-cyan-400">
                            ✓
                        </div>

                        <div>
                            <h4 class="font-semibold text-white">Availability</h4>
                            <p class="text-slate-400">Open to opportunities and collaboration</p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Contact form -->
            <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6 md:p-8">

                <form action="#" method="POST" class="space-y-5">

                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                            Your Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your name"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-400"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-300">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-400"
                        >
                    </div>

                    <!-- Subject -->
                    <div>
                        <label for="subject" class="mb-2 block text-sm font-medium text-slate-300">
                            Subject
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            placeholder="What is this about?"
                            required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-400"
                        >
                    </div>

                    <!-- Message -->
                    <div>
                        <label for="message" class="mb-2 block text-sm font-medium text-slate-300">
                            Your Message
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="Write your message here..."
                            required
                            class="w-full resize-none rounded-lg border border-slate-700 bg-slate-950 px-4 py-3 text-white placeholder-slate-500 outline-none transition focus:border-cyan-400"
                        ></textarea>
                    </div>

                    <!-- Submit button -->
                    <button
                        type="submit"
                        class="w-full rounded-lg bg-cyan-500 px-6 py-3 font-semibold text-slate-950 transition hover:bg-cyan-400"
                    >
                        Send Message
                    </button>

                </form>

                <p class="mt-4 text-xs text-slate-500">
                    Contact form submission will be enabled when we connect
                    the form to Laravel's backend.
                </p>

            </div>
        </div>
    </div>
</section>
