<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Luqman Al Hakim</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            color: #ffffff;
            background: url('{{ asset('images/download (5).gif') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 3rem 2rem;
            position: relative;
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.1) 100%);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 0;
        }

        .container {
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 10;
        }

        /* Custom Audio Toggle */
        .audio-toggle {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .audio-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        .music-icon {
            font-size: 1.2rem;
            animation: pulse 2s infinite;
        }

        .audio-toggle.paused .music-icon {
            animation: none;
            opacity: 0.5;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* Hidden default audio */
        #bgm {
            display: none;
        }

        /* Header / Profile */
        .header {
            text-align: center;
            margin-bottom: 3.5rem;
        }

        .profile-pic {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.78);
            object-fit: cover;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .profile-pic:hover {
            transform: scale(1.08) rotate(5deg);
        }

        h1 {
            font-weight: 700;
            font-size: 3rem;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .subtitle {
            font-weight: 400;
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            letter-spacing: 1px;
        }

        /* Tables */
        .section-title {
            font-size: 1.8rem;
            margin: 3rem 0 1.5rem;
            font-weight: 600;
            display: inline-block;
            position: relative;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 40px;
            height: 4px;
            background: #ffffff;
            border-radius: 2px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .table-wrapper {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1.2rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        th {
            background: rgba(255, 255, 255, 0.15);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            color: rgba(255,255,255,0.9);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.12);
        }

        strong {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .tech-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 0.4rem;
            margin-bottom: 0.4rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        
        a.demo-link {
            display: inline-block;
            color: #ffffff;
            text-decoration: none;
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.6);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        a.demo-link:hover {
            background: #ffffff;
            color: #333;
            border-color: #ffffff;
            box-shadow: 0 4px 12px rgba(255,255,255,0.3);
        }

        a.description-link {
            color: #ffffff;
            text-decoration: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.6);
            cursor: pointer;
            transition: all 0.3s ease;
            padding-bottom: 2px;
        }

        a.description-link:hover {
            border-bottom-color: #ffffff;
            color: #ffff99;
            text-shadow: 0 0 10px rgba(255, 255, 153, 0.5);
        }

        footer {
            margin-top: 4rem;
            text-align: center;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
            letter-spacing: 1px;
        }

        /* Jumpscare Effect */
        .jumpscare-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .jumpscare-overlay.active {
            display: flex;
            animation: jumpscareAppear 1s ease-out forwards;
        }

        .jumpscare-overlay.fade-out {
            animation: jumpscareDisappear 0.8s ease-in forwards;
        }

        .jumpscare-image {
            max-width: 90vw;
            max-height: 90vh;
            object-fit: contain;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.8);
            animation: jumpscareScale 1s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes jumpscareAppear {
            0% {
                opacity: 0;
                transform: scale(0.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes jumpscareDisappear {
            0% {
                opacity: 1;
                transform: scale(1);
            }
            100% {
                opacity: 0;
                transform: scale(0.3);
            }
        }

        @keyframes jumpscareScale {
            0% {
                transform: scale(0.5);
            }
            100% {
                transform: scale(1);
            }
        }

        /* Tablet (768px and down) */
        @media (max-width: 768px) {
            body {
                padding: 2rem 1rem;
            }

            .container {
                padding: 2rem 1.5rem;
                border-radius: 16px;
            }

            h1 {
                font-size: 2.2rem;
            }

            .subtitle {
                font-size: 1rem;
            }

            .profile-pic {
                width: 120px;
                height: 120px;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: 1.5rem;
                margin: 2rem 0 1rem;
            }

            th, td {
                padding: 0.9rem;
                font-size: 0.95rem;
            }

            strong {
                font-size: 1rem;
            }

            .audio-toggle {
                top: 1rem;
                right: 1rem;
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }

            footer {
                margin-top: 2rem;
                font-size: 0.85rem;
            }
        }

        /* Mobile Medium (480px to 768px) */
        @media (max-width: 480px) {
            body {
                padding: 1.5rem 0.75rem;
            }

            .container {
                padding: 1.5rem 1rem;
                border-radius: 12px;
                max-width: 100%;
            }

            h1 {
                font-size: 1.8rem;
                margin-bottom: 0.25rem;
            }

            .subtitle {
                font-size: 0.9rem;
            }

            .header {
                margin-bottom: 2rem;
            }

            .profile-pic {
                width: 100px;
                height: 100px;
                margin-bottom: 0.75rem;
                border-width: 3px;
            }

            .section-title {
                font-size: 1.3rem;
                margin: 1.5rem 0 0.8rem;
            }

            .section-title::after {
                width: 30px;
                height: 3px;
            }

            .table-wrapper {
                border-radius: 12px;
                margin-bottom: 1rem;
                overflow-x: auto;
            }

            table {
                font-size: 0.85rem;
            }

            th {
                font-size: 0.75rem;
                padding: 0.8rem 0.6rem;
            }

            td {
                padding: 0.8rem 0.6rem;
            }

            strong {
                font-size: 0.95rem;
                display: block;
            }

            .audio-toggle {
                top: 0.75rem;
                right: 0.75rem;
                padding: 0.35rem 0.6rem;
                font-size: 0.8rem;
                gap: 0.3rem;
            }

            .music-icon {
                font-size: 1rem;
            }

            .audio-text {
                display: none;
            }

            a.demo-link {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }

            footer {
                margin-top: 1.5rem;
                font-size: 0.8rem;
            }
        }

        /* Mobile Small (max-width 360px) */
        @media (max-width: 360px) {
            body {
                padding: 1rem 0.5rem;
            }

            .container {
                padding: 1rem 0.75rem;
                border-radius: 10px;
            }

            h1 {
                font-size: 1.5rem;
            }

            .profile-pic {
                width: 85px;
                height: 85px;
            }

            .section-title {
                font-size: 1.1rem;
            }

            table {
                font-size: 0.8rem;
            }

            th, td {
                padding: 0.6rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="container">
        <!-- Custom Audio Toggle -->
        <div class="audio-toggle" id="audio-toggle">
            <span class="music-icon">♪</span>
            <span class="audio-text">BGM</span>
        </div>

        <audio id="bgm" loop autoplay>
            <source src="{{ asset('audio/Nyan Cat! [Official].mp3') }}" type="audio/mpeg">
        </audio>

        <div class="header">
            <img src="{{ asset('images/profileimg.jpg') }}" alt="Profile" class="profile-pic">
            <h1>Luqman Al Hakim</h1>
            <p class="subtitle">Portofolio</p>
        </div>

        <h2 class="section-title">Deskripsi</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="25%">Skill</th>
                        <th width="20%">Level</th>
                        <th width="55%">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($skills as $skill)
                    <tr>
                        <td><strong>{{ $skill->name }}</strong></td>
                        <td>{{ $skill->level }}</td>
                        <td>{{ $skill->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <h2 class="section-title">Projects</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th width="30%">Project Name</th>
                        <th width="70%">Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($projects as $project)
                    <tr>
                        <td><strong>{{ $project->title }}</strong></td>
                        <td>
                            @php
                                $description = $project->description;
                                // Cek jika ada kata "klik" atau "lihat" dalam deskripsi
                                if (stripos($description, 'klik') !== false || stripos($description, 'lihat') !== false) {
                                    // Extract filename if it exists (e.g., "PETAYU.pdf")
                                    $filename = null;
                                    preg_match('/([a-zA-Z0-9_-]+\.pdf)/i', $description, $matches);
                                    if (!empty($matches[1])) {
                                        $filename = $matches[1];
                                    }
                                    
                                    if ($filename) {
                                        // Remove filename from description for display
                                        $displayText = trim(preg_replace('/([a-zA-Z0-9_-]+\.pdf)/i', '', $description));
                            @endphp
                                        <a href="{{ route('view-pdf', $filename) }}" class="description-link">{{ $displayText }}</a>
                            @php
                                    } else {
                                        echo $description;
                                    }
                                } else {
                                    echo $description;
                                }
                            @endphp
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <footer>
            <p>&copy; {{ date('Y') }} SMK TI AIRLANGGA</p>
        </footer>
    </div>

    <!-- Jumpscare Element -->
    <div class="jumpscare-overlay" id="jumpscare-overlay">
        <img src="{{ asset('images/download (28).jpg') }}" alt="Surprise!" class="jumpscare-image" id="jumpscare-image">
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const audio = document.getElementById('bgm');
            const audioToggle = document.getElementById('audio-toggle');
            
            audio.volume = 1.0;
            
            // Try playing immediately
            let playPromise = audio.play();
            
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    // Playing successfully
                    audioToggle.classList.remove('paused');
                }).catch(error => {
                    // Autoplay blocked, wait for first interaction
                    audioToggle.classList.add('paused');
                    const startAudio = () => {
                        audio.play();
                        audioToggle.classList.remove('paused');
                        ['click', 'scroll', 'mousemove', 'keydown', 'touchstart'].forEach(evt => 
                            document.removeEventListener(evt, startAudio)
                        );
                    };

                    ['click', 'scroll', 'mousemove', 'keydown', 'touchstart'].forEach(evt => 
                        document.addEventListener(evt, startAudio, { once: true })
                    );
                });
            }

            // Click toggle button to manually play/pause
            audioToggle.addEventListener('click', function(e) {
                e.stopPropagation(); // prevent triggering the document click
                if (audio.paused) {
                    audio.play();
                    audioToggle.classList.remove('paused');
                } else {
                    audio.pause();
                    audioToggle.classList.add('paused');
                }
            });

            // Jumpscare Effect - trigger immediately
            function triggerJumpscare() {
                const overlay = document.getElementById('jumpscare-overlay');
                overlay.classList.add('active');
                overlay.classList.remove('fade-out');

                // Wait 1.5 seconds then fade out smoothly
                setTimeout(() => {
                    overlay.classList.add('fade-out');
                    setTimeout(() => {
                        overlay.classList.remove('active', 'fade-out');
                    }, 500);
                }, 1500);
            }

            // Trigger jumpscare immediately when page loads
            triggerJumpscare();
        });
    </script>
</body>
</html>
