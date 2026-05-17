<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UA STEAM</title>
    <style>
        body { 
            margin: 0; 
            font-family: "Motiva Sans", Arial, Helvetica, sans-serif; 
            background: #171a21; 
            color: #c6d4df; 
        }
        
        header {
            background: #171a21;
            min-height: 80px;
            display: flex;
            align-items: center;
            padding: 10px 15%;
            box-shadow: 0 0 7px rgba(0,0,0,0.5);
            transition: padding 0.3s ease;
        }

        .nav-container { 
            display: flex; 
            align-items: center; 
            gap: 30px; 
            width: 100%;
        }

        .logo-text { 
            font-size: 26px; 
            font-weight: 800; 
            color: #b8b6b4; 
            text-decoration: none; 
            letter-spacing: 2px; 
            cursor: default; 
            user-select: none; 
            white-space: nowrap;
        }

        nav { 
            display: flex; 
            gap: 20px; 
            flex-wrap: wrap;
        }

        nav a { 
            color: #b8b6b4; 
            text-decoration: none; 
            font-size: 14px; 
            font-weight: bold; 
            text-transform: uppercase; 
            padding: 5px 0; 
            transition: 0.2s; 
            white-space: nowrap;
        }

        nav a:hover { color: #ffffff; }
        nav a.active { color: #1a9fff; border-bottom: 3px solid #1a9fff; }
        
        .admin-link { color: #67c1f5 !important; } 

        .user-info { 
            margin-left: auto; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            font-size: 14px; 
            color: #b8b6b4; 
        }

        .user-avatar { 
            width: 34px; 
            height: 34px; 
            border-radius: 2px; 
            border: 1px solid #1a9fff; 
            object-fit: cover; 
            background: #222; 
        }

        @media (max-width: 1024px) {
            header { padding: 10px 5%; }
        }

        @media (max-width: 768px) {
            header {
                padding: 15px 20px;
            }

            .nav-container {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }

            nav {
                justify-content: center;
                gap: 15px;
            }

            .user-info {
                margin-left: 0;
                flex-direction: row;
                background: rgba(0,0,0,0.2);
                padding: 5px 15px;
                border-radius: 4px;
            }

            .logo-text {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="nav-container">
            <span class="logo-text">UA STEAM</span>
            
            <nav>
                <a href="/library" class="{{ request()->is('library') ? 'active' : '' }}">БІБЛІОТЕКА</a>
                <a href="/community" class="{{ request()->is('community') ? 'active' : '' }}">СПІЛЬНОТА</a>
                
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="/games/create" class="admin-link {{ request()->is('games/create') ? 'active' : '' }}">СТВОРИТИ ГРУ</a>
                    @endif
                @endauth

                @auth
                    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">{{ Auth::user()->name }}</a>
                @else
                    <a href="/login" class="{{ request()->is('login') ? 'active' : '' }}">УВІЙТИ</a>
                @endauth
            </nav>

            <div class="user-info">
                @auth
                    <div style="text-align: right;">
                        <span style="display: block; color: #fff; font-weight: bold; font-size: 13px;">{{ Auth::user()->name }} ▿</span>
                    </div>
                    <img src="{{ Auth::user()->avatar ? asset(ltrim(Auth::user()->avatar, '/')) : asset('images/default-avatar.jpg') }}" 
                         class="user-avatar"
                         onerror="this.src='https://via.placeholder.com/34'">
                @endauth
            </div>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>
</body>
</html>