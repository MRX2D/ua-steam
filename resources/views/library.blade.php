<x-app-layout>
    <div style="background: #0b141d; min-height: 100vh; color: #acb2b8; padding: 40px 10%; font-family: 'Motiva Sans', Sans-serif;">
        
        <div style="display: flex; justify-content: space-between; border-bottom: 2px solid #FFD700; padding-bottom: 10px; margin-bottom: 30px;">
            <h1 style="color: #FFD700; font-size: 24px; font-weight: bold; margin: 0;">📁 МОЯ БІБЛІОТЕКА</h1>
            <span style="color: #556772;">Усього ігор: {{ $games->count() }}</span>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            
            @foreach($games as $game)
                <div style="width: 300px; background: rgba(0,0,0,0.3); transition: 0.2s; border: 1px solid #333; border-radius: 4px; overflow: hidden; position: relative;" onmouseover="this.style.transform='scale(1.02)'; this.style.borderColor='#FFD700'" onmouseout="this.style.transform='scale(1)'; this.style.borderColor='#333'">
                    
                    <a href="/game/{{ $game->id }}" style="display: block;">
                        <img src="{{ asset($game->cover_image) }}" style="width: 100%; height: 150px; object-fit: cover; border-bottom: 2px solid #FFD700;">
                    </a>
                    
                    <div style="padding: 15px;">
                        <h3 style="color: white; font-size: 16px; margin: 0 0 10px 0; font-weight: bold;">{{ $game->title }}</h3>
                        
                        @php
                            $randomHours = rand(2, 150) . ',' . rand(0, 9);
                            $randomProgress = rand(10, 100);
                        @endphp

                        <div style="display: flex; justify-content: space-between; font-size: 12px; color: #ccc; margin-bottom: 5px;">
                            <span>Час у грі:</span>
                            <span style="color: white;">{{ $randomHours }} год.</span>
                        </div>
                        
                        <div style="width: 100%; height: 4px; background: #222; border-radius: 2px; margin-bottom: 15px;">
                            <div style="width: {{ $randomProgress }}%; height: 100%; background: #FFD700; border-radius: 2px;"></div>
                        </div>

                        @if(auth()->user()?->is_admin)
                            <form action="/game/{{ $game->id }}" method="POST" onsubmit="return confirm('Ти впевнений, що хочеш назавжди видалити цю гру з Бібліотеки?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="width: 100%; background: rgba(255, 50, 50, 0.1); color: #ff4d4d; border: 1px solid #ff4d4d; padding: 8px; border-radius: 3px; font-weight: bold; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#ff4d4d'; this.style.color='white'" onmouseout="this.style.background='rgba(255, 50, 50, 0.1)'; this.style.color='#ff4d4d'">
                                    🗑 Видалити гру
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>