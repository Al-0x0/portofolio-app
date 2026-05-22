<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Viewer - {{ $filename }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: url('{{ asset('images/download (3).gif') }}') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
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
            max-width: 1000px;
            width: 100%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .title {
            color: #ffffff;
            font-size: 1.8rem;
            font-weight: 600;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.6);
            padding: 0.7rem 1.5rem;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: #ffffff;
            color: #333;
            border-color: #ffffff;
            box-shadow: 0 4px 12px rgba(255,255,255,0.3);
            transform: translateX(-4px);
        }

        .pdf-container {
            width: 100%;
            height: 70vh;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .pdf-container embed,
        .pdf-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .pdf-info {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
        }

        .pdf-info a {
            color: #ffffff;
            text-decoration: underline;
            transition: color 0.2s ease;
        }

        .pdf-info a:hover {
            color: #ffff99;
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 1.5rem 1rem;
                border-radius: 16px;
            }

            .title {
                font-size: 1.3rem;
            }

            .pdf-container {
                height: 60vh;
            }

            .back-btn {
                width: 100%;
                justify-content: center;
                padding: 0.6rem 1rem;
            }

            .header {
                flex-direction: column-reverse;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 1rem;
                border-radius: 12px;
                gap: 1rem;
            }

            .title {
                font-size: 1.1rem;
            }

            .pdf-container {
                height: 50vh;
            }

            .back-btn {
                font-size: 0.85rem;
                padding: 0.5rem 0.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="container">
        <div class="header">
            <h1 class="title">PDF Viewer</h1>
            <a href="{{ route('portfolio') }}" class="back-btn">
                <span>←</span>
                <span>Back</span>
            </a>
        </div>

        <div class="pdf-container">
            <embed src="{{ asset('documents/' . $filename) }}" type="application/pdf" />
        </div>

        <div class="pdf-info">
            <p>Viewing: <strong>{{ $filename }}</strong></p>
            <p><a href="{{ asset('documents/' . $filename) }}" download>Download PDF</a></p>
        </div>
    </div>
</body>
</html>
