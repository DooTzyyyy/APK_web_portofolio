<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $user->name }} | Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-100 to-gray-200 text-gray-800">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 backdrop-blur bg-white/70 shadow-sm">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">

        <h1 class="font-bold text-lg text-blue-600">
            {{ $user->name }}
        </h1>

        <div class="hidden md:flex gap-6 text-sm font-medium">
            <a href="#about" class="hover:text-blue-600 transition">About</a>
            <a href="#skills" class="hover:text-blue-600 transition">Skills</a>
            <a href="#projects" class="hover:text-blue-600 transition">Projects</a>
            <a href="#contact" class="hover:text-blue-600 transition">Contact</a>
        </div>

    </div>
</nav>

<div class="max-w-6xl mx-auto px-4 py-24">

    <!-- HERO -->
    <section class="text-center mb-24">

    <div class="w-28 h-28 mx-auto mb-6 rounded-full overflow-hidden
            bg-gradient-to-r from-blue-500 to-indigo-500
            flex items-center justify-center shadow-xl">

    <img src="{{ asset('image/image.png') }}"
         class="w-full h-full object-cover rounded-full">
</div>

    <h1 class="text-4xl md:text-6xl font-extrabold">
       Aldo supriatna

    </h1>

    <p class="text-gray-500 mt-4 text-lg">
        {{ $user->short_bio ?? 'Web Developer' }}
    </p>

</section>
    <!-- ABOUT -->
    <section id="about" class="mb-24">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">
            About Me
        </h2>

        <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition">
            <p class="text-gray-700 leading-relaxed">
            <div class="text-sm text-gray-600 space-y-2">
                <p><b>Vision:</b> {{ optional($user->about)->professional_vision ?? '-' }}</p>
                <p><b>Mission:</b> {{ optional($user->about)->mission ?? '-' }}</p>
                <p><b>Location:</b> {{ optional($user->about)->location ?? '-' }}</p>
                <p><b>Date of Birth:</b> {{ optional($user->about)->date_of_birth ?? '-' }}</p>
            </div>
        </div>
    </section>

   <!-- SKILLS -->
    <section id="skills" class="mb-24">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">
            Skills
        </h2>

        <div class="flex flex-wrap gap-3">
            @foreach($user->skills as $skill)
                <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-medium hover:bg-blue-200 hover:scale-105 transition">
                    {{ $skill->skill_name }}
                </span>
            @endforeach
        </div>
    </section>

    <!-- EXPERIENCE -->
    <section class="mb-24">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">
            Experience
        </h2>

        <div class="space-y-6">
            @foreach($user->experiences as $exp)
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-xl hover:-translate-y-1 transition">
                    <h3 class="font-bold text-lg">
                        {{ $exp->position_title }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        {{ $exp->organization_name }} •
                        {{ $exp->start_date->format('M Y') }} -
                        {{ $exp->is_current ? 'Present' : optional($exp->end_date)->format('M Y') }}
                    </p>

                    <p class="mt-3 text-gray-700">
                        {{ $exp->description }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- PROJECT -->
    <section id="projects" class="mb-24">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">
            Projects
        </h2>

        <div class="grid md:grid-cols-2 gap-8">
            @foreach($user->projects as $project)
                <div class="bg-white rounded-xl shadow hover:shadow-2xl transition overflow-hidden group">

                    @if($project->thumbnail)
                        <img src="{{ asset('storage/'.$project->thumbnail) }}"
                             class="w-full h-48 object-cover group-hover:scale-110 transition duration-500">
                    @endif

                    <div class="p-5">
                        <h3 class="font-bold text-lg">
                            {{ $project->project_title }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            {{ $project->role }} • {{ $project->project_type }}
                        </p>

                        <p class="text-sm mt-2 text-gray-700">
                            {{ $project->description }}
                        </p>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach(explode(',', $project->technologies ?? '') as $tech)
                                <span class="text-xs bg-gray-200 px-2 py-1 rounded">
                                    {{ trim($tech) }}
                                </span>
                            @endforeach
                        </div>

                        <div class="mt-4 flex gap-4">
                            @if($project->project_url)
                                <a href="{{ $project->project_url }}" target="_blank"
                                   class="text-blue-600 text-sm hover:underline">
                                    🔗 Live
                                </a>
                            @endif

                            @if($project->github_url)
                                <a href="{{ $project->github_url }}" target="_blank"
                                   class="text-gray-700 text-sm hover:underline">
                                    💻 GitHub
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="mb-10">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-500 pl-3">
            Contact
        </h2>

        <div class="flex flex-wrap gap-4">
            @foreach($user->contacts as $contact)
                <div class="bg-white px-5 py-3 rounded-xl shadow hover:shadow-lg hover:scale-105 transition text-sm">
                <p>Email: {{ $contact->email ?? 'aldosupriatna012@gmail.com' }}</p>
                    <p>Phone: {{ $contact->phone ?? '+6285860315762' }}</p>
                    <p>Address: {{ $contact->address ?? 'JL.Bebedahan2' }}</p>
                </div>
            @endforeach
        </div>
    </section>

</div>

</body>
</html>
