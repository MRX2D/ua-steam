<x-guest-layout>
    <div style="background: #171a21; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; font-family: 'Motiva Sans', sans-serif; padding: 40px 0;">
        
        <a href="/" style="font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 30px; letter-spacing: 3px; text-decoration: none;">UA STEAM</a>

        <div style="background: #1b2838; padding: 40px; border-radius: 4px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); width: 100%; max-width: 450px;">
            <h2 style="color: #1a9fff; text-transform: uppercase; text-align: center; margin-bottom: 30px; font-size: 24px; font-weight: bold;">СТВОРИТИ АКАУНТ</h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Логін (Ім'я акаунта)</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                    <x-input-error :messages="$errors->get('name')" style="color: #ff4d4d; font-size: 12px; margin-top: 5px;" />
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Електронна пошта</label>
                    <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                    <x-input-error :messages="$errors->get('email')" style="color: #ff4d4d; font-size: 12px; margin-top: 5px;" />
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Пароль</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                    <x-input-error :messages="$errors->get('password')" style="color: #ff4d4d; font-size: 12px; margin-top: 5px;" />
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Підтвердження пароля</label>
                    <input type="password" name="password_confirmation" required style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                    <x-input-error :messages="$errors->get('password_confirmation')" style="color: #ff4d4d; font-size: 12px; margin-top: 5px;" />
                </div>

                <button type="submit" style="width: 100%; background: linear-gradient(to right, #1a9fff, #0771bc); color: white; border: none; padding: 15px; border-radius: 2px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-bottom: 20px;">
                    Зареєструватися
                </button>

                <div style="text-align: center; font-size: 13px;">
                    <a href="{{ route('login') }}" style="color: #fff; text-decoration: none;">Вже є акаунт? <span style="color: #1a9fff;">Увійти</span></a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>