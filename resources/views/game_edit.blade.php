<x-app-layout>
    <div style="background: #0b141d; min-height: 100vh; color: #acb2b8; padding: 40px 10%; font-family: 'Motiva Sans', Sans-serif;">
        
        <h1 style="color: white; font-size: 26px; margin-bottom: 20px; font-weight: normal;">РЕДАГУВАТИ ГРУ: {{ $game->title }}</h1>

        <form action="/game/{{ $game->id }}/update" method="POST" enctype="multipart/form-data" style="background: rgba(0,0,0,0.2); padding: 30px; border: 1px solid #333;">
            
            @csrf 

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #556772; margin-bottom: 5px;">Назва гри</label>
                <input type="text" name="title" value="{{ $game->title }}" required style="width: 100%; padding: 10px; background: #16212d; border: 1px solid #000; color: white;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #556772; margin-bottom: 5px;">Опис гри</label>
                <textarea name="description" required style="width: 100%; padding: 10px; background: #16212d; border: 1px solid #000; color: white; min-height: 100px;">{{ $game->description }}</textarea>
            </div>

            <div style="margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #222;">
                <label style="display: block; color: #FFD700; margin-bottom: 5px; font-weight: bold;">🖼️ Змінити головну обкладинку (Залиш порожнім, щоб не міняти)</label>
                <input type="file" name="cover_image" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Змінити скріншот 1 (Залиш порожнім, щоб не міняти)</label>
                <input type="file" name="screenshot1" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Змінити скріншот 2 (Залиш порожнім, щоб не міняти)</label>
                <input type="file" name="screenshot2" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; color: #66c0f4; margin-bottom: 5px;">📸 Змінити скріншот 3 (Залиш порожнім, щоб не міняти)</label>
                <input type="file" name="screenshot3" style="color: white; background: #16212d; padding: 10px; border: 1px solid #000; width: 100%;">
            </div>

            <button type="submit" style="background: linear-gradient(to right, #28a745, #1e7e34); color: white; border: none; padding: 15px 30px; border-radius: 2px; font-weight: bold; cursor: pointer; text-transform: uppercase;">
                Зберегти зміни
            </button>
            
            <a href="/game/{{ $game->id }}" style="margin-left: 15px; color: #acb2b8; text-decoration: none; font-size: 14px;">Скасувати</a>
        </form>

    </div>
</x-app-layout>