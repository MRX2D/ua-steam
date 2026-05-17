<x-guest-layout>
    <div style="background: #171a21; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; font-family: 'Motiva Sans', sans-serif;">
        
        <a href="/" style="font-size: 36px; font-weight: 800; color: #fff; margin-bottom: 30px; letter-spacing: 3px; text-decoration: none;">UA STEAM</a>

        <div style="background: #1b2838; padding: 40px; border-radius: 4px; box-shadow: 0 4px 15px rgba(0,0,0,0.5); width: 100%; max-width: 400px;">
            <h2 style="color: #1a9fff; text-transform: uppercase; text-align: center; margin-bottom: 15px; font-size: 24px; font-weight: bold;">НОВИЙ ПАРОЛЬ</h2>
            
            <p style="color: #b8b6b4; font-size: 13px; text-align: center; margin-bottom: 30px;">
                Створіть новий пароль для акаунта <br><b style="color: white;">{{ session('reset_email') }}</b>
            </p>

            <form method="POST" action="/fast-reset">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Новий пароль</label>
                    <input type="password" name="password" required autofocus style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                    <x-input-error :messages="$errors->get('password')" style="color: #ff4d4d; font-size: 12px; margin-top: 5px;" />
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: #b8b6b4; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Підтвердження пароля</label>
                    <input type="password" name="password_confirmation" required style="width: 100%; padding: 12px; background: #32353c; border: none; color: #fff; border-radius: 2px;">
                </div>

                <button type="submit" style="width: 100%; background: linear-gradient(to right, #1a9fff, #0771bc); color: white; border: none; padding: 15px; border-radius: 2px; font-weight: bold; cursor: pointer; text-transform: uppercase; margin-bottom: 20px;">
                    Зберегти пароль
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>