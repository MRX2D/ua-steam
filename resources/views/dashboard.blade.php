<x-app-layout>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div x-data="{ showEdit: false }" style="background: #010a11; min-height: 100vh; color: white; padding: 40px 10%; font-family: 'Segoe UI', sans-serif; margin-top: -20px;">
        
        <div style="width: 100%; height: 350px; border-radius: 15px; background-image: url('{{ asset(Auth::user()->background) }}'); background-size: cover; background-position: center; border: 2px solid #FFD700; margin-bottom: -120px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.8);">
            <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 180px; background: linear-gradient(to top, rgba(1,10,17,1), transparent); border-bottom-left-radius: 15px; border-bottom-right-radius: 15px;"></div>
        </div>

        <div x-show="!showEdit" style="position: relative; z-index: 10; max-width: 900px; margin: 0 auto; background: rgba(0, 0, 0, 0.75); border: 2px solid #FFD700; border-radius: 15px; padding: 40px; display: flex; align-items: flex-start; gap: 40px; box-shadow: 0 15px 40px rgba(0,0,0,0.8); backdrop-filter: blur(8px);">
            
            <div style="border: 4px solid #FFD700; border-radius: 15px; width: 220px; height: 220px; background: #002d5e; display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: 0 0 30px rgba(255, 215, 0, 0.3); flex-shrink: 0;">
                <img src="{{ asset(Auth::user()->avatar) }}" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="flex-grow: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <h1 style="font-size: 50px; color: #FFD700; margin: 0; text-shadow: 3px 3px 6px rgba(0,0,0,0.9); letter-spacing: 2px; text-transform: uppercase;">
                            {{ Auth::user()->name }}
                        </h1>
                        <p style="color: #FFD700; font-weight: bold; margin: 5px 0 0 0; font-size: 18px;">📍 Хмельницький, Україна</p>
                    </div>
                    
                    <div style="text-align: center;">
                        <p style="margin: 0 0 5px 0; font-size: 16px; font-weight: bold; color: #FFD700;">Рівень</p>
                        <div style="border: 4px solid #FFD700; border-radius: 50%; width: 70px; height: 70px; display: inline-flex; align-items: center; justify-content: center; font-size: 26px; color: #FFD700; font-weight: bold; background: #001f3f; box-shadow: 0 0 20px rgba(255, 215, 0, 0.5);">
                            24
                        </div>
                    </div>
                </div>
                
                <div style="background: rgba(255, 215, 0, 0.05); padding: 20px; border-radius: 10px; margin-top: 25px; border-left: 6px solid #FFD700; font-style: italic; color: #e0e0e0; font-size: 16px; white-space: pre-wrap; line-height: 1.5;">{{ Auth::user()->bio ?? '"Вітаємо у моєму профілі UA STEAM. Курсова за ніч — це не міф, це стиль життя."' }}</div>

                <div style="margin-top: 30px;">
                    <button @click="showEdit = true" style="background: transparent; border: 2px solid #FFD700; color: #FFD700; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; transition: 0.3s;" onmouseover="this.style.background='#FFD700'; this.style.color='#010a11'" onmouseout="this.style.background='transparent'; this.style.color='#FFD700'">
                        ⚙️ РЕДАГУВАТИ ПРОФІЛЬ
                    </button>
                </div>
            </div>
        </div>

        <div x-show="showEdit" style="display: none; position: relative; z-index: 10; max-width: 600px; margin: 0 auto; background: rgba(0, 0, 0, 0.85); border: 2px solid #FFD700; border-radius: 15px; padding: 40px; box-shadow: 0 15px 40px rgba(0,0,0,0.8); backdrop-filter: blur(10px);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #FFD700; padding-bottom: 15px; margin-bottom: 25px;">
                <h3 style="color: #FFD700; margin: 0; font-size: 24px; text-transform: uppercase; font-weight: bold;">⚙️ Налаштування</h3>
                <button @click="showEdit = false" style="background: transparent; border: none; color: #FFD700; font-size: 28px; cursor: pointer; transition: 0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='#FFD700'">✖</button>
            </div>

            <form action="{{ route('profile.visuals') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- ДОДАНО ПОЛЕ ДЛЯ ІМЕНІ --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #FFD700; margin-bottom: 8px; font-size: 15px; font-weight: bold;">Ваше Ім'я:</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" required style="width: 100%; color: white; background: rgba(255,255,255,0.05); padding: 10px; border-radius: 5px; font-size: 14px; border: 1px solid #FFD700; outline: none; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #FFD700; margin-bottom: 8px; font-size: 15px; font-weight: bold;">Новий Аватар:</label>
                    <input type="file" name="avatar" style="width: 100%; color: white; background: rgba(255,255,255,0.05); padding: 10px; border-radius: 5px; font-size: 14px; border: 1px solid #FFD700; cursor: pointer;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #FFD700; margin-bottom: 8px; font-size: 15px; font-weight: bold;">Новий Фон:</label>
                    <input type="file" name="background" style="width: 100%; color: white; background: rgba(255,255,255,0.05); padding: 10px; border-radius: 5px; font-size: 14px; border: 1px solid #FFD700; cursor: pointer;">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: #FFD700; margin-bottom: 8px; font-size: 15px; font-weight: bold;">Про мене:</label>
                    <textarea name="bio" rows="5" style="width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border: 1px solid #FFD700; color: #fff; font-size: 15px; border-radius: 5px; resize: none; outline: none; box-sizing: border-box;">{{ Auth::user()->bio }}</textarea>
                </div>

                <button type="submit" style="width: 100%; background: #FFD700; color: #010a11; border: none; padding: 15px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 18px; text-transform: uppercase;" onmouseover="this.style.background='#ffea00'" onmouseout="this.style.background='#FFD700'">
                    ЗБЕРЕГТИ ЗМІНИ
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" style="margin-top: 25px; border-top: 1px solid rgba(255, 77, 77, 0.3); padding-top: 25px;">
                @csrf
                <button type="submit" style="width: 100%; background: transparent; border: 1px solid #ff4d4d; color: #ff4d4d; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; font-size: 15px;" onmouseover="this.style.background='#ff4d4d'; this.style.color='#fff'" onmouseout="this.style.background='transparent'; this.style.color='#ff4d4d'">
                    ВИЙТИ З АКАУНТА
                </button>
            </form>

        </div>

    </div>
</x-app-layout>