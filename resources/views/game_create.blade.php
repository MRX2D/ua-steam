<x-app-layout>
    <div style="background: #0b141d; min-height: 100vh; color: #acb2b8; padding: 40px 10%; font-family: 'Motiva Sans', Sans-serif;">
        
        <h1 style="color: white; font-size: 26px; margin-bottom: 20px; font-weight: normal;">ДОДАТИ НОВУ ГРУ</h1>

        <form action="/game/store" method="POST" enctype="multipart/form-data" style="background: rgba(0,0,0,0.2); padding: 30px; border: 1px solid #333;">
            
            @csrf 

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #556772; margin-bottom: 5px;">Назва гри</label>
                <input type="text" name="title" required style="width: 100%; padding: 10px; background: #16212d; border: 1px solid #000; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #556772; margin-bottom: 5px;">Опис гри</label>
                <textarea name="description" required style="width: 100%; padding: 10px; background: #16212d; border: 1px solid #000; color: white; min-height: 100px;"></textarea>
            </div>

            <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #222;">
                <label style="display: block; color: #FFD700; margin-bottom: 5px; font-weight: bold;">🖼️ Головна обкладинка (Файл)</label>
                <input type="file" name="cover_image" required style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Скріншот галереї 1 (Файл)</label>
                <input type="file" name="screenshot1" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Скріншот галереї 2 (Файл)</label>
                <input type="file" name="screenshot2" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Скріншот галереї 3 (Файл)</label>
                <input type="file" name="screenshot3" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            {{-- Кнопка відправки --}}
            <button type="submit" style="background: linear-gradient(to right, #1a9fff, #0771bc); color: white; border: none; padding: 15px 30px; border-radius: 2px; font-weight: bold; cursor: pointer; text-transform: uppercase;">
                Опублікувати в UA STEAM
            </button>
        </form>

    </div>
</x-app-layout>