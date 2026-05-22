<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | PAY</title>

    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@300;400;500;600;700&family=Lexend+Mega:wght@700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Lexend Deca', sans-serif;
            background:#E9DED6;
            overflow:hidden;
        }

        .page{
            min-height:100vh;
            padding:40px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
        }

        /* ================= TITLE ================= */

        .hero{
            margin-bottom:40px;
        }

        .create{
            width:430px;
            border:1.5px solid #111;
            border-radius:999px;
            padding:18px 34px;
            font-size:82px;
            font-weight:400;
            margin-bottom:22px;
        }

        .row{
            display:flex;
            align-items:center;
            gap:20px;
            margin-bottom:20px;
        }

        .your{
            background:#000;
            color:#fff;
            padding:16px 34px;
            border-radius:999px;
            font-size:92px;
            font-weight:400;
        }

        .account{
            background:#ff0048;
            color:#fff3d7;
            padding:16px 50px;
            border-radius:999px;
            font-size:92px;
            font-weight:600;
        }

        .desc{
            font-size:28px;
            max-width:700px;
            line-height:1.4;
        }

        /* ================= FORM ================= */

        form{
            width:100%;
        }

        .grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:30px;
            margin-top:40px;
        }

        .field label{
            display:block;
            font-size:20px;
            margin-bottom:10px;
            font-weight:600;
        }

        .input{
            width:100%;
            height:66px;
            border:1.5px solid #111;
            border-radius:999px;
            padding:0 24px;
            background:#E9DED6;
        }

        .input input{
            width:100%;
            height:100%;
            border:none;
            outline:none;
            background:transparent;
            font-size:18px;
            font-family:'Lexend Deca', sans-serif;
        }

        .input input:-webkit-autofill,
        .input input:-webkit-autofill:hover,
        .input input:-webkit-autofill:focus,
        .input input:-webkit-autofill:active{
    -webkit-box-shadow:0 0 0 1000px #E9DED6 inset !important;
    -webkit-text-fill-color:#000 !important;
    transition:background-color 9999s ease-in-out 0s;
    font-family:'Lexend Deca', sans-serif;
}

        /* ================= BUTTON ================= */

.buttons{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:18px;
    margin-top:60px;
}

.buttons a{
    width:100%;
    text-decoration:none;
}

.btn{
    width:100%;
    height:72px;
    border:none;
    border-radius:999px;
    background:#ff0048;
    color:#fff;
    font-size:28px;
    font-weight:600;
    cursor:pointer;
    transition:.3s;
    font-family:'Lexend Deca', sans-serif;
}

.btn:hover{
    background:#000;
    color:#fff;
}

        /* ================= FOOTER ================= */

        .footer{
            margin-top:60px;
            display:flex;
            align-items:center;
            gap:14px;
        }

        .tag{
            min-width:130px;
            height:60px;
            border:1.5px solid #111;
            border-radius:999px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:34px;
            font-weight:600;
        }

        .marquee{
            flex:1;
            height:60px;
            background:#000;
            border-radius:999px;
            overflow:hidden;
            display:flex;
            align-items:center;
        }

        .track{
            white-space:nowrap;
            color:#ff0048;
            font-size:34px;
            animation:scroll 15s linear infinite;
            font-weight:500;
        }

        @keyframes scroll{
            from{
                transform:translateX(100%);
            }
            to{
                transform:translateX(-100%);
            }
        }

        /* ================= MOBILE ================= */

        @media(max-width:900px){

            .create{
    width:fit-content;
    margin-bottom:22px;
}

.footer{
    display:none;
}

            body{
                overflow:auto;
            }

            .page{
                padding:20px;
            }

            .create,
            .your,
            .account{
                font-size:50px;
                width:auto;
            }

            .row{
                flex-direction:column;
                align-items:flex-start;
            }

            .grid{
                grid-template-columns:1fr;
            }

            .buttons{
                grid-template-columns:1fr;
            }

            .footer{
                flex-direction:column;
            }

            .track{
                font-size:20px;
            }
        }

    </style>
</head>
<body>

<div class="page">

    <div>

        <div class="hero">

            <div class="create">Create</div>

            <div class="row">
                <div class="your">Your</div>
                <div class="account">Account</div>
            </div>

            <div class="desc">
                Join to PAY website, create your account here!
            </div>

        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid">

                <div class="field">
                    <label>Full Name</label>

                    <div class="input">
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required>
                    </div>
                </div>

                <div class="field">
                    <label>Password</label>

                    <div class="input">
                        <input type="password"
                               name="password"
                               required>
                    </div>
                </div>

                <div class="field">
                    <label>Email</label>

                    <div class="input">
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required>
                    </div>
                </div>

                <div class="field">
                    <label>Confirm Email</label>

                    <div class="input">
                        <input type="password"
                               name="password_confirmation"
                               required>
                    </div>
                </div>

            </div>

            <div class="buttons">

                <button type="submit" class="btn">
                    Sign Up
                </button>

<a href="{{ route('login') }}" class="btn"
   style="display:flex;align-items:center;justify-content:center;text-decoration:none;">
    Already Register
</a>

                <button type="submit" class="btn">
                    Register
                </button>

            </div>

        </form>

    </div>

    <!-- FOOTER -->
    <div class="footer">

        <div class="tag">
            PAY
        </div>

        <div class="marquee">
            <div class="track">
                MODERN PAYROLL SYSTEM FOR EVERY BUSINESS •
                MODERN PAYROLL SYSTEM FOR EVERY BUSINESS •
                MODERN PAYROLL SYSTEM FOR EVERY BUSINESS •
            </div>
        </div>

        <div class="tag">
            ROLL
        </div>

    </div>

</div>

</body>
</html>