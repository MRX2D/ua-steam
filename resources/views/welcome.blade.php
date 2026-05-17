<x-app-layout>
    <div style="background: #0b141d; min-height: 100vh; color: #acb2b8; padding: 40px 10%; font-family: 'Motiva Sans', Sans-serif;">
        
        {{-- Верхній рядок: Заголовок + Адмінська кнопка --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="color: white; font-size: 26px; margin: 0; font-weight: normal;">КРАМНИЦЯ</h1>

            {{-- Магія доступу: Тільки для Адміна --}}
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('games.create') }}" style="background: #67c1f5; color: #0b141d; padding: 8px 16px; text-decoration: none; border-radius: 3px; font-weight: bold; font-size: 14px; transition: 0.2s;" onmouseover="this.style.background='#41a0d6'" onmouseout="this.style.background='#67c1f5'">
                        + СТВОРИТИ ГРУ
                    </a>
                @endif
            @endauth
        </div>

        {{-- Список ігор --}}
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            
            @foreach($games as $game)
                <a href="/game/{{ $game->id }}" style="text-decoration: none; width: 300px; background: rgba(0,0,0,0.2); transition: 0.2s; border: 1px solid #333; display: block;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    
                    <img src="{{ asset($game->cover_image) }}" style="width: 100%; height: 140px; object-fit: cover; border-bottom: 2px solid #FFD700;">
                    
                    <div style="padding: 15px;">
                        <h3 style="color: white; font-size: 16px; margin: 0 0 10px 0;">{{ $game->title }}</h3>
                        <p style="font-size: 12px; margin: 0; color: #556772;">УСІ ВІДГУКИ: <span style="color: #FFD700;">{{ $game->rating ?? 'Змішані' }}</span></p>
                    </div>
                </a>
            @endforeach

        </div>

    </div>
</x-app-layout>