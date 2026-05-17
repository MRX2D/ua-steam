<x-app-layout>
    <div style="background: #0b141d; min-height: 100vh; color: #acb2b8; padding: 20px 10%; font-family: 'Motiva Sans', Sans-serif;">
        
        @if(auth()->user()?->is_admin)
            <div style="margin-bottom: 15px;">
                <a href="/game/{{ $game->id }}/edit" style="display: inline-block; background: #1a9fff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 2px; font-size: 13px; font-weight: bold; transition: 0.2s; text-transform: uppercase; letter-spacing: 0.5px;" onmouseover="this.style.filter='brightness(1.2)'" onmouseout="this.style.filter='brightness(1)'">
                    📝 Редагувати дані гри
                </a>
            </div>
        @endif

        <h1 style="color: white; font-size: 24px; margin-bottom: 12px; font-weight: normal; letter-spacing: 0.5px;">{{ $game->title }}</h1>

        <div style="display: flex; gap: 16px; background: rgba(0,0,0,0.2); margin-bottom: 20px;">
            
            <div style="flex: 1.9;">
                <div id="main-view" style="width: 100%; height: 320px; background: #000 url('{{ $game->screenshot1 ? asset($game->screenshot1) : 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=600' }}') no-repeat center; background-size: contain; border: 1px solid #000; box-shadow: 0 0 10px rgba(0,0,0,0.4); transition: background-image 0.2s ease;"></div>
                
                <div style="margin-top: 6px; display: flex; gap: 4px;">
                    
                    <div class="thumb" 
                         style="width: 100px; height: 56px; background: url('{{ $game->screenshot1 ? asset($game->screenshot1) : 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?q=80&w=600' }}') no-repeat center; background-size: cover; border: 2px solid #FFD700; cursor: pointer; transition: 0.1s;"
                         onclick="switchMainImage(this)">
                    </div>
                    
                    <div class="thumb" 
                         style="width: 100px; height: 56px; background: url('{{ $game->screenshot2 ? asset($game->screenshot2) : 'https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=600' }}') no-repeat center; background-size: cover; border: 1px solid transparent; opacity: 0.6; cursor: pointer; transition: 0.1s;" 
                         onmouseover="this.style.opacity='1'; this.style.borderColor='#66c0f4';" 
                         onmouseout="if(this.style.borderColor !== 'rgb(255, 215, 0)') { this.style.opacity='0.6'; this.style.borderColor='transparent'; }"
                         onclick="switchMainImage(this)">
                    </div>
                    
                    <div class="thumb" 
                         style="width: 100px; height: 56px; background: url('{{ $game->screenshot3 ? asset($game->screenshot3) : 'https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=600' }}') no-repeat center; background-size: cover; border: 1px solid transparent; opacity: 0.6; cursor: pointer; transition: 0.1s;" 
                         onmouseover="this.style.opacity='1'; this.style.borderColor='#66c0f4';" 
                         onmouseout="if(this.style.borderColor !== 'rgb(255, 215, 0)') { this.style.opacity='0.6'; this.style.borderColor='transparent'; }"
                         onclick="switchMainImage(this)">
                    </div>
                </div>
            </div>

            <div style="flex: 1.1; background: #16212d; padding: 0 0 12px 0; display: flex; flex-direction: column; justify-content: space-between; max-height: 382px; border-radius: 2px; overflow: hidden;">
                <div>
                    <img src="{{ asset($game->cover_image) }}" style="width: 100%; height: 160px; object-fit: cover; border-bottom: 2px solid #FFD700;">
                    
                    <div style="padding: 12px 12px 0 12px;">
                        <p style="font-size: 13px; line-height: 1.4; color: #c6d4df; margin: 0 0 12px 0; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden;">

                        </p>
                        
                        <div style="font-size: 12px; display: flex; flex-direction: column; gap: 7px;">
                            <div style="display: flex; align-items: center;">
                                <span style="color: #556772; width: 110px; text-transform: uppercase; font-size: 11px;">Усі відгуки:</span>
                                <span style="color: #66c0f4; font-weight: bold;">{{ $game->rating }}</span>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <span style="color: #556772; width: 110px; text-transform: uppercase; font-size: 11px;">Дата виходу:</span>
                                <span style="color: white;">2026</span>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <span style="color: #556772; width: 110px; text-transform: uppercase; font-size: 11px;">Розробник:</span>
                                <span style="color: #66c0f4;">{{ $game->developer }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="padding: 0 12px;">
                    <button style="background: linear-gradient(to right, #28a745, #1e7e34); color: white; border: none; padding: 10px 0; border-radius: 2px; font-weight: normal; cursor: pointer; width: 100%; font-size: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);" onmouseover="this.style.filter='brightness(1.1)'" onmouseout="this.style.filter='brightness(1)'">
                        Грати
                    </button>
                </div>
            </div>

        </div>

        <div style="background: rgba(0,0,0,0.3); padding: 16px; border: 1px solid #1a2736; border-radius: 2px;">
            <h3 style="color: white; border-bottom: 1px solid #1a2736; padding-bottom: 6px; text-transform: uppercase; font-size: 13px; margin: 0 0 10px 0; letter-spacing: 0.5px;">Системні вимоги</h3>
            <div style="display: flex; gap: 40px; font-size: 12px; line-height: 1.5;">
                <div style="flex: 1;">
                    <p style="color: #556772; font-weight: bold; margin: 0 0 4px 0; text-transform: uppercase;">Мінімальні:</p>
                    <p style="white-space: pre-line; color: #acb2b8; margin: 0;">{{ $game->requirements ?? "Не вказано" }}</p>
                </div>
                <div style="flex: 1;">
                    <p style="color: #556772; font-weight: bold; margin: 0 0 4px 0; text-transform: uppercase;">Рекомендовані:</p>
                    <p style="color: #acb2b8; margin: 0;">
                        Процесор: i7-12700K<br>
                        Пам'ять: 16 GB RAM<br>
                        Відеокарта: RTX 3070 (8GB)<br>
                        Місце на диску: 100 GB
                    </p>
                </div>
            </div>
        </div>

    </div>

    <script>
        function switchMainImage(element) {
            const mainView = document.getElementById('main-view');
            if (!mainView) return;

            mainView.style.backgroundImage = element.style.backgroundImage;
            
            const thumbs = document.querySelectorAll('.thumb');
            thumbs.forEach(t => {
                t.style.borderColor = 'transparent';
                t.style.opacity = '0.6';
            });
            
            element.style.borderColor = '#FFD700';
            element.style.opacity = '1';
        }
    </script>
</x-app-layout>