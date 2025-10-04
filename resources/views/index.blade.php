<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PALS</title>
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
    <header>
        <div class="navbar">
            <h3><a href="#" data-target="home">PALS: Peer-to-Peer Assisted Learning System</a></h3>
            
            <div class="menu-toggle" id="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <nav id="navbar-links">
                <div class="mobile-nav-header">
                    <button id="close-menu" class="close-button">&times;</button>
                </div>
                <ul>
                    <li><a href="#" data-target="about">About</a></li>
                    <li><a href="#" data-target="how">How It Works</a></li>
                    <li><a href="#" data-target="features">Features</a></li>
                </ul>
            <div class="button-controls mobile-only">
                <a href="{{ url('auth/login-form') }}" class="btn btn-lined">Login</a>
                <a href="{{ url('auth/register-form') }}" class="btn btn-solid">Sign Up</a>
            </div>
        </nav>

        <div class="button-controls desktop-only">
            <a href="{{ url('auth/login-form') }}" class="btn btn-lined">Login</a>
            <a href="{{ url('auth/register-form') }}" class="btn btn-solid">Sign Up</a>
        </div>
        </div>
    </header>
    <main>
        <section id="home" class="page-section">
            <div class="content">
                <div class="left">
                    <h1>Learn Math Together,<br>Succeed Together</h1>
                    <p>PALS connects Senior High School students for peer-to-peer tutoring in General Mathematics, making learning comfortable, relatable, and emotionally supportive.</p>
                    <div class="button-controls-home">
                        <a href="{{ url('auth/register-form') }}" class="bt btn-solids">Get Started</a>
                        <a href="#" class="bt btn-lineds" data-target="about">Learn More</a>
                    </div>
                </div>
                <div class="right">
                    <img src="{{ asset('assets/home_img.png') }}" alt="HOME">
                </div>
            </div>
        </section>

        <section id="about" class="page-section">
            <h2>Why PALS Exists</h2>
            <p>General Mathematics is one of the hardest subject in secondary education. We're changing that.</p>
            
            <div class="content">
                <div class="left">
                    <div class="left-content">
                        <div class="left-item">
                            <img src="{{ asset('assets/check.png') }}" alt="check">
                            <div class="cons">
                                <h3>Peer-to-Peer Learning</h3>
                                <p>Students learn better from peers who understand their struggles and can explain concepts in relatable ways.</p>
                            </div>
                        </div>
                        <div class="left-item">
                            <img src="{{ asset('assets/check.png') }}" alt="check">
                            <div class="cons">
                                <h3>Emotional Support</h3>
                                <p>Learning with peers builds confidence and reducces anxiety around challenging subjects.</p>
                            </div>
                        </div>
                        <div class="left-item">
                            <img src="{{ asset('assets/check.png') }}" alt="">
                            <div class="cons">
                                <h3>AI-Enhanced Learning</h3>
                                <p>Our AI tools guide sessions, provide resources, and asses progres to ensure effective learning.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="right">
                    <img src="{{ asset('assets/why_img.png') }}" alt="why_img">
                </div>
            </div>
        </section>

        <section id="how" class="page-section">
            <h2>How PALS Works</h2>
            <p>Our platform is easy to connect with peers for effective learning sessions.</p>

            <div class="content">
                <div class="flex-content">
                    <div class="flex-box1">
                        <div class="flex-item">
                            <img src="{{ asset('assets/icon1.png') }}" alt="icon1">
                            <h3>1. Register & Verify</h3>
                            <p>Sign up with your student information and get verified</p>
                        </div>
                        <div class="flex-item">
                            <img src="{{ asset('assets/icon1.png') }}" alt="icon1">
                            <h3>1. Register & Verify</h3>
                            <p>Sign up with your student information and get verified</p>
                        </div>
                        <div class="flex-item">
                            <img src="{{ asset('assets/icon1.png') }}" alt="icon1">
                            <h3>1. Register & Verify</h3>
                            <p>Sign up with your student information and get verified</p>
                        </div>
                    </div>
                    <div class="flex-box2">
                        <div class="flex-item">
                            <img src="{{ asset('assets/icon1.png') }}" alt="icon1">
                            <h3>1. Register & Verify</h3>
                            <p>Sign up with your student information and get verified</p>
                        </div>
                        <div class="flex-item">
                            <img src="{{ asset('assets/icon1.png') }}" alt="icon1">
                            <h3>1. Register & Verify</h3>
                            <p>Sign up with your student information and get verified</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="page-section">
            <h2>Key Features</h2>
            <p>PALS combines peer learning with AI technology to create an effective learning environment</p>

            <div class="content">
                <div class="grid-content">
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>PALS combines peer learning with AI technology to create an effective learning environment</p>
                    </div>
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>Sign up with your student information and get verified</p>
                    </div>
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>© 2025 PALS: Peer-to-Peer Assisted Learning System All rights reserved.</p>
                    </div>
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>PALS combines peer learning with AI technology to create an effective learning environment</p>
                    </div>
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>PALS combines peer learning with AI technology to create an effective learning environment</p>
                    </div>
                    <div class="grid-item">
                        <h3>AI-Matching System</h3>
                        <p>Our AI tools guide sessions, provide resources, and asses progres to ensure effective learning.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <p class="text-muted mb-0 py-2">© 2025 PALS: Peer-to-Peer Assisted Learning System All rights reserved.</p>
    </footer>

    <script src="{{ asset('js/index.js') }}"></script>
</body>
</html>