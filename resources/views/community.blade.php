<x-app-layout>
    <div style="background: #010a11; min-height: 100vh; color: white; padding: 40px 10%; font-family: 'Segoe UI', sans-serif;">
        
        <h2 style="color: #FFD700; border-bottom: 2px solid #FFD700; padding-bottom: 10px; text-transform: uppercase; letter-spacing: 2px;">
            👥 Спільнота UA STEAM
        </h2>

        <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 20px;">

            @foreach($posts as $post)
                <div style="background: rgba(255, 215, 0, 0.05); border: 1px solid rgba(255, 215, 0, 0.2); padding: 20px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; position: relative;">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <img src="{{ $post->user->avatar ? asset(ltrim($post->user->avatar, '/')) : asset('images/default-avatar.jpg') }}" 
                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255, 215, 0, 0.3);">
                        
                        <div>
                            <h3 style="margin: 0; color: #FFD700; font-size: 18px;">{{ $post->content }}</h3>
                            <p style="margin: 5px 0 0 0; color: #888; font-size: 13px;">
                                Опублікував <b>{{ $post->user->name }}</b> · {{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="text-align: center; background: rgba(0,0,0,0.3); padding: 10px; border-radius: 5px; min-width: 80px;">
                            {{-- Наш хитрий лічильник-муляж, який дає красиві цифри від ID поста --}}
                            <span style="display: block; font-weight: bold; color: #FFD700;">
                                {{ (($post->id * 7 + 3) % 19) + 2 }}
                            </span>
                            <span style="font-size: 11px; color: #888;">відповідей</span>
                        </div>

                        @if($post->user_id == Auth::id() || auth()->user()?->is_admin)
                            <form action="{{ route('community.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Видалити це обговорення?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #ff4d4d; color: white; border: none; width: 30px; height: 30px; border-radius: 5px; cursor: pointer; font-weight: bold;">✕</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach

            <div style="margin-top: 30px; background: rgba(0,0,0,0.3); padding: 25px; border-radius: 10px; border: 1px dashed #FFD700;">
                <h4 style="margin: 0 0 15px 0; color: #FFD700;">Створити нове обговорення:</h4>
                <form action="{{ route('community.store') }}" method="POST">
                    @csrf
                    <textarea name="content" required placeholder="Напишіть тему або питання..." style="width: 100%; background: #001f3f; border: 1px solid #FFD700; border-radius: 5px; padding: 10px; color: white; min-height: 80px; margin-bottom: 15px; outline: none;"></textarea>
                    <button type="submit" style="background: #FFD700; color: #010a11; border: none; padding: 10px 25px; border-radius: 5px; font-weight: bold; cursor: pointer;">ОПУБЛІКУВАТИ</button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>