
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PAY — Payroll Assistant</title>

<link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@300;400;500;600;700&family=Lexend+Mega:wght@400;600;700;800;900&display=swap" rel="stylesheet">

<style>

*,
*::before,
*::after{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

:root{
    --bg:#F0E6DA;
    --white:#ffffff;
    --black:#000000;
    --red:#FD3D01;
    --purple:#5601CB;
    --blue:#2330F9;
    --crimson:#E8003D;
    --yellow:#FFE600;
    --green:#00FF41;
}

html,
body{
    width:100%;
    height:100%;
    overflow:hidden;
}

body{
    background:var(--bg);
    font-family:'Lexend Deca', sans-serif;

    display:flex;
    gap:16px;

    padding:16px;
}

/* ===================================
   SIDEBAR
=================================== */

.sidebar{
    width:160px;
    flex-shrink:0;

    display:flex;
    flex-direction:column;
    gap:10px;
}

.logo-card{
    background:var(--white);

    border-radius:16px;
    height:96px;

    display:flex;
    align-items:center;
    justify-content:center;

    box-shadow:0 2px 8px rgba(0,0,0,.08);
}

.logo-text{
    font-family:'Lexend Mega', sans-serif;
    font-weight:900;
    font-size:42px;
    letter-spacing:-5px;

    color:var(--black);
}

/* NAV */

.nav-card{
    border-radius:16px;

    padding:14px;

    display:flex;
    flex-direction:column;
    justify-content:flex-end;

    height:84px;

    text-decoration:none;

    position:relative;

transition:
height .8s cubic-bezier(.22,1,.36,1),
transform .5s cubic-bezier(.22,1,.36,1),
box-shadow .5s ease,
background .4s ease;

    will-change:transform;
}

/* hover manual user */
.nav-card:hover{
    height:260px;
    transform:scale(1.04);
    z-index:2;
}

/* active dari scroll */
.nav-card.active{
    height:260px;
    transform:scale(1.04);
}

/* text */
.nav-card .num{
    font-size:10px;
    color:rgba(255,255,255,.6);
    margin-bottom:2px;
}

.nav-card .label{
    font-size:15px;
    font-weight:600;
    color:var(--white);
}

/* colors */
.red{ background:var(--red); }
.purple{ background:var(--purple); }
.black{ background:var(--black); }
.blue{ background:var(--blue); }
.crimson{ background:var(--crimson); }
.yellow{ background:var(--yellow); }
.green{ background:var(--green); }

.yellow .num,
.yellow .label,
.green .num,
.green .label{
    color:black;
}

/* ===================================
   MAIN SCROLL
=================================== */

.main-scroll{
    flex:1;

    height:calc(100vh - 32px);

    overflow-y:auto;

    scroll-behavior:smooth;
}

.main-scroll::-webkit-scrollbar{
    width:0;
}

/* ===================================
   HERO SECTION
=================================== */

.hero-section{
    background:#EDE3D8;

    border-radius:20px;
    border:1.5px solid rgba(0,0,0,.12);

    display:flex;
    flex-direction:column;

    padding:32px 36px 28px;

    position:relative;
    overflow:hidden;

    min-height:calc(100vh - 32px);
}

/* top */

.main-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
}

.main-top-left h2,
.main-top-right h2{
    font-size:18px;
    font-weight:500;
    line-height:1.3;
}

.main-top-right{
    text-align:right;
}

/* giant */

.giant-pay{
    font-family:'Lexend Mega', sans-serif;
    font-weight:400;

    font-size:clamp(300px, 44vw, 650px);

    letter-spacing:-12px;

    line-height:1;

    text-align:center;

    flex:1;

    display:flex;
    align-items:flex-end;
    justify-content:center;

    padding-bottom:40px;
    padding-top:80px;
}

/* bottom */

.main-bottom{
    display:flex;
    align-items:center;
    justify-content:space-between;

    padding-top:24px;

    border-top:1px solid rgba(0,0,0,.12);
}

.tagline{
    font-size:13px;
    color:rgba(0,0,0,.45);
}

.cta-group{
    display:flex;
    gap:10px;
}

.btn{
    padding:10px 24px;

    border-radius:999px;

    text-decoration:none;

    font-size:13px;
    font-weight:600;

    transition:
    transform .25s ease,
    background .25s ease,
    color .25s ease,
    box-shadow .25s ease;

    cursor:pointer;
}

/* hover umum */
.btn:hover{
    transform:translateY(-3px);

    box-shadow:0 10px 25px rgba(0,0,0,.15);
}

/* outline hover */
.btn-outline:hover{
    background:black;
    color:white;
}

/* fill hover */
.btn-fill:hover{
    background:#FD3D01;

    border-color:#FD3D01;
}

.btn-outline{
    border:1.5px solid black;
    color:black;
}

.btn-fill{
    background:black;
    color:white;
}

/* dots */

.dot-grid{
    position:absolute;

    right:36px;
    top:80px;

    display:grid;
    grid-template-columns:repeat(6, 8px);

    gap:10px;

    opacity:.12;
}

.dot-grid span{
    width:4px;
    height:4px;

    border-radius:50%;

    background:black;
}

/* ===================================
   HELLO CARD
=================================== */

.hello-card{
    margin-top:16px;

    background:#FD3D01;

    border-radius:20px;

    min-height:90vh;

    overflow:hidden;
}

.hello-top-bar{
    height:14px;

    margin:14px;

    border-radius:999px;

    background:#ff5c2c;
}

.hello-inner{
    padding:40px;

    color:white;

    min-height:calc(90vh - 40px);

    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.hello-number{
    font-size:70px;
    font-weight:300;
}

.hello-title{
    font-size:170px;
    line-height:.9;
}

/* ===================================
   WE ARE PAY
=================================== */

.pay-card{
    margin-top:16px;

    background:#EDE3D8;

    border-radius:20px;

    border:1px solid rgba(0,0,0,.15);

    padding:40px;
}

.pay-card h1{
    font-size:180px;

    font-weight:500;

    text-align:center;

    margin-bottom:30px;

    line-height:.9;
}

.pay-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;

    border-top:1px solid rgba(0,0,0,.2);
    border-bottom:1px solid rgba(0,0,0,.2);

    padding:30px 0;
}

.pay-left{
    max-width:260px;

    font-size:18px;
    line-height:1.5;
}

.pay-right{
    font-size:180px;
    font-weight:400;

    color:#FD3D01;

    line-height:.9;
}

.pay-bottom{
    margin-top:30px;

    font-size:200px;
    font-weight:400;

    color:#FD3D01;

    line-height:.9;
}

.pay-footer{
    margin-top:30px;

    font-size:14px;

    color:#FD3D01;
}

/* ===================================
   BIG TEXT CARD
=================================== */

.text-card{
    margin-top:16px;

    background:#FD3D01;

    border-radius:20px;

    padding:50px;

    min-height:100vh;

    color:white;

    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.text-card p{
    font-size:64px;
    line-height:1.08;

    max-width:1100px;

    margin-bottom:80px;
}

.text-footer{
    display:flex;
    justify-content:space-between;

    font-size:14px;
}

/* ===================================
   RESPONSIVE
=================================== */

@media(max-width:1000px){

    .sidebar{
        display:none;
    }

    .giant-pay{
    font-family:'Lexend Deca', sans-serif;
    font-weight:400;

    font-size:clamp(300px, 44vw, 650px);

    letter-spacing:-12px;

    line-height:1;

    text-align:center;

    flex:1;

    display:flex;
    align-items:flex-end;
    justify-content:center;

    padding-bottom:40px;
    padding-top:80px;
}

    .hello-title{
        font-size:100px;
    }

    .pay-card h1{
        font-size:70px;
    }

    .pay-bottom{
        font-size:70px;
    }

    .pay-right{
        font-size:70px;
    }

    .text-card p{
        font-size:36px;
    }

}

body{
    font-family:'Lexend Deca', sans-serif;
}

/* paksa semua elemen ikut Lexend Deca */
h1, h2, h3, p, span, a, div{
    font-family:'Lexend Deca', sans-serif;
}

/* ACTIVE NAV BY SCROLL */

.nav-card.active{
    height:140px;
    transform:scale(1.04);
}

/* ===================================
   NETWORK SECTION
=================================== */

.network-card{
    margin-top:16px;

    background:var(--bg);

    border-radius:22px;

    border:1.5px solid rgba(0,0,0,.16);

    min-height:100vh;

    padding:42px 42px 34px;

    position:relative;

    overflow:hidden;
}

.network-wrap{
    height:100%;

    display:flex;
    flex-direction:column;
}

/* ROW */

.network-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;

    gap:40px;
}

/* SPACING PER ROW */

.row-top{
    padding-bottom:28px;
}

.row-middle{
    padding:34px 0;
}

.row-bottom{
    padding-top:28px;
}

/* LINE */

.network-line{
    width:100%;
    height:1px;

    background:rgba(0,0,0,.15);
}

/* LEFT WORD */

.network-left{
    font-size:235px;

    line-height:.88;

    color:#2330F9;

    font-weight:400;

    letter-spacing:-12px;

    padding-left:8px;
}

/* RIGHT WORD */

.network-right{
    display:flex;
    align-items:center;

    line-height:.85;
}

/* ORANGE */

.orange{
    color:#FD3D01;

    font-size:235px;

    font-weight:300;

    line-height:.8;

    margin:0 10px;
}

/* BLACK LETTER */

.black-letter{
    font-size:245px;

    font-weight:900;

    color:black;

    letter-spacing:-16px;

    line-height:.82;
}

/* BLUE WORD */

.blue-word{
    font-size:225px;

    font-weight:400;

    color:#2330F9;

    letter-spacing:-12px;

    line-height:.85;
}

/* DESC */

.network-desc{
    width:360px;

    font-size:30px;

    line-height:1.15;

    color:black;

    font-weight:500;

    padding-top:24px;

    padding-left:8px;
}

/* CIRCLE T */

.circle-letter{
    width:210px;
    height:210px;

    background:black;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    color:white;

    font-size:122px;

    font-weight:500;

    margin:0 8px;

    transform:translateY(2px);
}

/* BOTTOM */

.bottom-word{
    padding-right:12px;
}

/* FOOTER */

.network-footer{
    position:absolute;

    left:42px;
    right:42px;
    bottom:28px;

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.footer-left{
    color:#2330F9;

    font-size:18px;
}

.footer-right{
    font-size:22px;

    color:black;
}

/* ===================================
   HOVER
=================================== */

.network-right,
.network-left,
.circle-letter,
.orange,
.blue-word,
.black-letter{
    transition:
    transform .45s cubic-bezier(.22,1,.36,1),
    letter-spacing .45s ease;
}

.network-card:hover .network-left{
    transform:translateX(6px);
}

.network-card:hover .network-right{
    transform:translateX(-6px);
}

.network-card:hover .blue-word{
    letter-spacing:-8px;
}

/* ===================================
   RESPONSIVE
=================================== */

@media(max-width:1000px){

    .network-card{
        padding:24px;
    }

    .network-row{
        flex-direction:column;

        gap:22px;
    }

    .network-left,
    .orange,
    .black-letter,
    .blue-word{
        font-size:92px;

        letter-spacing:-4px;
    }

    .circle-letter{
        width:92px;
        height:92px;

        font-size:52px;
    }

    .network-desc{
        width:100%;

        font-size:18px;

        padding-top:0;
    }

    .footer-left,
    .footer-right{
        font-size:14px;
    }

}

/* MOBILE AUTH */

.mobile-auth{
    display:none;
    gap:10px;
}

.desktop-login-text{
    font-size:13px;
    color:rgba(0,0,0,.6);
}

@media(max-width:1000px){

    .cta-group{
        width:100%;
    }

    .mobile-auth{
        display:flex;
        width:100%;
        flex-wrap:nowrap;
        gap:10px;
    }

    .mobile-auth .btn{
        flex:1;
        text-align:center;

        padding:10px 14px;
        font-size:12px;
    }

    .desktop-login-text{
        display:none;
    }

    .main-bottom{
        flex-direction:column;
        align-items:flex-start;
        gap:16px;
    }

}

</style>

</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo-card">
        <span class="logo-text">PAY</span>
    </div>

    <a href="#hello" class="nav-card red" id="nav-hello">
        <p class="num">01</p>
        <p class="label">Hello</p>
    </a>

    <a href="#about" class="nav-card purple" id="nav-about">
        <p class="num">02</p>
        <p class="label">About</p>
    </a>

    <a href="#payroll" class="nav-card black" id="nav-payroll">
        <p class="num">03</p>
        <p class="label">Payroll</p>
    </a>

    <a href="#network" class="nav-card blue" id="nav-network">
        <p class="num">04</p>
        <p class="label">Tagline</p>
    </a>

    <a href="{{ route('login') }}" class="nav-card yellow">
        <p class="num">05</p>
        <p class="label">Sign In</p>
    </a>

    <a href="{{ route('register') }}" class="nav-card green">
        <p class="num">06</p>
        <p class="label">Sign Up</p>
    </a>

</aside>

<!-- MAIN -->
<main class="main-scroll">

    <!-- HERO -->
    <section id="hero" class="hero-section">

        <div class="dot-grid">

            <span></span><span></span><span></span>
            <span></span><span></span><span></span>

            <span></span><span></span><span></span>
            <span></span><span></span><span></span>

            <span></span><span></span><span></span>
            <span></span><span></span><span></span>

        </div>

        <!-- TOP -->
        <div class="main-top">

            <div class="main-top-left">
                <h2>
                    Payroll<br>
                    Assistant
                </h2>
            </div>

            <div class="main-top-right">
                <h2>
                    Payroll<br>
                    Arrangement for<br>
                    You
                </h2>
            </div>

        </div>

        <!-- GIANT -->
        <div class="giant-pay">
            PAY
        </div>

        <!-- BOTTOM -->
        <div class="main-bottom">

            <span class="tagline">
                Kelola gaji karyawan dengan mudah & efisien.
            </span>

        <div class="cta-group">

            <div class="cta-group">

    @auth

    <a href="{{ url('/dashboard') }}" class="btn btn-fill">
        Dashboard
    </a>

    @else

    {{-- DESKTOP --}}
    <span class="desktop-login-text">
        Please login or register to continue
    </span>

    {{-- MOBILE BUTTON --}}
    <div class="mobile-auth">

        <a href="{{ route('login') }}" class="btn btn-outline">
            Sign In
        </a>

        <a href="{{ route('register') }}" class="btn btn-fill">
            Sign Up
        </a>

    </div>

    @endauth

</div>

        @auth

            {{-- sudah login --}}
        <a href="{{ url('/dashboard') }}" class="btn btn-fill">
                Dashboard
        </a>

        @else

        {{-- belum login → jadi teks saja --}}
            <span style="font-size:13px; color:rgba(0,0,0,.6);">
                    Please login or register to continue
        </span>

            @endauth

            </div>

        </div>

    </section>

    <!-- HELLO -->

    <section id="hello" class="hello-card">

        <div class="hello-top-bar"></div>

        <div class="hello-inner">

            <div class="hello-number">
                01
            </div>

            <div class="hello-title">
                Hello
            </div>

        </div>

    </section>

    <!-- WE ARE PAY -->
  <section id="about" class="pay-card">

        <h1>
            We Are
        </h1>

        <div class="pay-row">

            <div class="pay-left">
                Manage salaries, attendance,
                payroll with a smart and
                platform for seamless management
                with ease
            </div>

            <div class="pay-right">
                PAY
            </div>

        </div>

        <div class="pay-bottom">
            Payroll
        </div>

        <div class="pay-footer">
            (Hello)
        </div>

    </section>

    <!-- BIG TEXT -->
    <section id="payroll" class="text-card">

        <p>
            Payroll management needs
            to be a smart solution.
        </p>

        <p>
            Manual systems and outdated payroll methods
            are leading to delays and payment inefficiency.
        </p>

        <p>
            When payroll becomes simple,
            being efficient is the greatest advantage.
        </p>

        <div class="text-footer">

            <span>(Hello)</span>

            <span>01/04</span>

        </div>

    </section>

    <!-- NETWORK -->
<section id="network" class="network-card">

    <div class="network-wrap">

        <!-- ROW 1 -->
        <div class="network-row row-top">

            <div class="network-left">
                The
            </div>

            <div class="network-right">
                <span class="orange">(</span>
                <span class="black-letter">P</span>
                <span class="orange">)</span>
                <span class="blue-word">ro</span>
            </div>

        </div>

        <!-- LINE -->
        <div class="network-line"></div>

        <!-- ROW 2 -->
        <div class="network-row row-middle">

            <div class="network-desc">
                A community<br>
                created by RM to be a<br>
                super connector for the<br>
                unusually talented.
            </div>

            <div class="network-right">
                <span class="orange">(</span>

                <span class="circle-letter">
                    A
                </span>

                <span class="orange">)</span>

                <span class="blue-word">dmin</span>
            </div>

        </div>

        <!-- LINE -->
        <div class="network-line"></div>

        <!-- ROW 3 -->
        <div class="network-row row-bottom">

            <div class="network-spacer"></div>

            <div class="network-right bottom-word">
                <span class="orange">(</span>
                <span class="black-letter">Y</span>
                <span class="orange">)</span>
                <span class="blue-word">ourpay</span>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="network-footer">

            <span class="footer-left">
                (Talent)
            </span>

            <span class="footer-right">
                ● 04 / 04
            </span>

        </div>

    </div>

</section>


</main>

{{-- JavaScript --}}
<script>

const sections = document.querySelectorAll("section[id]");
const navCards = document.querySelectorAll(".nav-card");

const observer = new IntersectionObserver(
    (entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                const id = entry.target.getAttribute("id");

                navCards.forEach(nav => {
                    nav.classList.remove("active");

                    if (nav.getAttribute("href") === "#" + id) {
                        nav.classList.add("active");
                    }
                });

            }

        });

    },
    {
        root: document.querySelector(".main-scroll"),
        threshold: 0.6   // section dianggap aktif kalau 60% terlihat
    }
);

// observe semua section
sections.forEach(sec => observer.observe(sec));

</script>

</body>
</html>