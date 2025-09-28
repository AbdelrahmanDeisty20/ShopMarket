@extends('web.layouts.app')
@section('content')
    <style>
        .profile-card {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
        }

        .avatar-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f46e5, #6d28d9);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            font-weight: bold;
            margin: 0 auto;
        }

        .profile-name {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0 5px;
        }

        .profile-email {
            font-size: 14px;
            color: #777;
        }

        .section-title {
            margin: 20px 0 15px;
            font-size: 16px;
            font-weight: bold;
            color: #222;
        }

        .form-grid {
            display: flex;
            flex-direction: column;
            gap: 14px;
            align-items: center;
        }

        .btn-gradient {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
            color: #fff;
            background: linear-gradient(135deg, #4f46e5, #6d28d9);
            border: none;
            cursor: pointer;
            transition: all .3s ease;
        }

        .btn-gradient:hover {
            opacity: .9;
            transform: translateY(-2px);
        }

        .msg-text {
            margin-top: 10px;
            font-size: 14px;
            color: var(--muted);
        }
    </style>
    <main class="container page-center">

        <div class="card profile-card fade-in">
            <div class="card-body text-center">

                <!-- صورة المستخدم -->
                <div class="avatar-circle mb-3">
                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>

                <!-- بيانات المستخدم -->
                <h2 class="profile-name">{{ $user->name }}</h2>
                <p class="profile-email">{{ $user->email }}</p>

                <hr class="my-4">

                <!-- تغيير كلمة السر -->
                <h4 class="section-title text-center">Change Password</h4>
                <form id="profileForm" class="form-grid">
                    @csrf
                    <input id="prof-pass-old" class="input" type="password" name="current_password"
                        placeholder="Current password" />
                    <input id="prof-pass-new" class="input" type="password" name="new_password"
                        placeholder="New password" />
                    <input id="prof-pass-new-confirm" class="input" type="password" name="new_password_confirmation"
                        placeholder="Confirm new password" />

                    <button id="btn-change-pass" type="submit" class="btn-gradient">Update</button>
                    <div id="prof-msg" class="msg-text"></div>
                </form>
            </div>
        </div>

    </main>
@endsection
