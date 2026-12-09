<?php
// Menentukan lokasi folder project secara otomatis
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$projectBase = preg_replace('~/admin$~', '', $scriptDir);

if ($projectBase === '/') {
    $projectBase = '';
}

$luviePath = $projectBase . '/assets/luvie/';

$currentPage = strtolower(basename($_SERVER['SCRIPT_NAME']));

$luvieExpression = 'luvie-01-senyum.png';
$luvieMessage = 'Haii! Welcome to Veloura Skin! ♡';

switch ($currentPage) {
    case 'index.php':
        $luvieExpression = 'luvie-01-senyum.png';
        $luvieMessage = 'Haii! Selamat datang di Veloura Skin! 🎀';
        break;

    case 'produk.php':
    case 'detail.php':
    case 'detail_produk.php':
        $luvieExpression = 'luvie-03-antusias.png';
        $luvieMessage = 'Yuk, cari produk favoritmu! ✨';
        break;

    case 'cart.php':
        $luvieExpression = 'luvie-02-gembira.png';
        $luvieMessage = 'Wahh, ada yang mau dibeli nih! 💗';
        break;

    case 'checkout.php':
        $luvieExpression = 'luvie-08-sayang.png';
        $luvieMessage = 'Sedikit lagi selesai! Semangat yaa! ♡';
        break;

    case 'success.php':
        $luvieExpression = 'luvie-02-gembira.png';
        $luvieMessage = 'Yeay! Pesananmu berhasil! 🎉';
        break;

    case 'login.php':
        $luvieExpression = 'luvie-01-senyum.png';
        $luvieMessage = 'Haloo! Selamat datang kembali! 💜';
        break;

    default:
        $luvieExpression = 'luvie-01-senyum.png';
        $luvieMessage = 'Haii! Ada yang bisa Luvie bantu? ♡';
}
?>

<style>
#luvie-widget {
    position: fixed;
    right: 22px;
    bottom: 20px;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    align-items: center;
}

#luvie-image {
    width: 115px;
    height: 115px;
    object-fit: contain;
    cursor: pointer;
    filter: drop-shadow(0 5px 10px rgba(120,50,150,.15));
    animation: luvieFloat 3s ease-in-out infinite;
    transition: .3s;
}

#luvie-image:hover {
    transform: scale(1.1);
}

#luvie-message {
    display: none;
    max-width: 210px;
    padding: 12px 16px;
    margin-bottom: 5px;
    background: white;
    color: #80518e;
    border: 1px solid #f1c9e7;
    border-radius: 18px 18px 4px 18px;
    box-shadow: 0 5px 20px rgba(140,80,150,.15);
    font-size: 13px;
    font-family: 'Nunito', sans-serif;
    font-weight: 800;
    text-align: center;
    animation: luviePop .3s ease;
}

#luvie-message.show {
    display: block;
}

#luvie-hint {
    background: #fff;
    color: #bb79a6;
    font-size: 10px;
    padding: 5px 12px;
    border-radius: 20px;
    margin-top: -3px;
    box-shadow: 0 3px 10px rgba(150,90,140,.1);
}

@keyframes luvieFloat {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes luviePop {
    from {
        opacity: 0;
        transform: scale(.8);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@media(max-width:600px) {
    #luvie-widget {
        right: 10px;
        bottom: 12px;
    }

    #luvie-image {
        width: 85px;
        height: 85px;
    }

    #luvie-message {
        max-width: 175px;
        font-size: 11px;
    }
}
</style>

<div id="luvie-widget">

    <div id="luvie-message" class="show">
        <?= htmlspecialchars($luvieMessage, ENT_QUOTES, 'UTF-8') ?>
    </div>

    <img
        id="luvie-image"
        src="<?= htmlspecialchars($luviePath . $luvieExpression, ENT_QUOTES, 'UTF-8') ?>"
        alt="Luvie - Veloura Skin Mascot"
        title="Klik Luvie untuk menyapa!"
    >

    <div id="luvie-hint">klik Luvie ♡</div>

</div>

<script>
(function() {

    const luvie = document.getElementById('luvie-image');
    const message = document.getElementById('luvie-message');

    if (!luvie || !message) return;

    const base = <?= json_encode($luviePath) ?>;

    const expressions = [
        {
            image: 'luvie-01-senyum.png',
            text: 'Haii! Jangan lupa mampir ke Veloura Skin! ♡'
        },
        {
            image: 'luvie-02-gembira.png',
            text: 'Yeay! Senang sekali melihatmu di sini! 🎀'
        },
        {
            image: 'luvie-03-antusias.png',
            text: 'Ada banyak hal menarik untuk dilihat! ✨'
        },
        {
            image: 'luvie-04-mengantuk.png',
            text: 'Hmmm... Luvie sedang istirahat sebentar 😴'
        },
        {
            image: 'luvie-05-bingung.png',
            text: 'Sedang mencari sesuatu? Luvie siap membantu!'
        },
        {
            image: 'luvie-06-terkejut.png',
            text: 'Waaah! Ada kejutan hari ini! 💜'
        },
        {
            image: 'luvie-07-sedih.png',
            text: 'Jangan bingung yaa, pelan-pelan saja ♡'
        },
        {
            image: 'luvie-08-sayang.png',
            text: 'Terima kasih sudah berkunjung! Love you! 💗'
        }
    ];

    let active = 0;
    let timer;

    function changeExpression(index) {
        active = index;
        luvie.src = base + expressions[index].image;
        message.textContent = expressions[index].text;
    }

    function randomExpression() {
        let next;

        do {
            next = Math.floor(Math.random() * expressions.length);
        } while (next === active);

        changeExpression(next);
    }

    function showMessage() {
        message.classList.add('show');

        clearTimeout(timer);

        timer = setTimeout(() => {
            message.classList.remove('show');
        }, 5000);
    }

    luvie.addEventListener('click', function() {
        randomExpression();
        showMessage();
    });

    // Sapaan awal menghilang setelah beberapa detik
    setTimeout(() => {
        message.classList.remove('show');
    }, 6000);

    // Ekspresi berubah secara berkala
    setInterval(() => {
        randomExpression();
    }, 20000);

})();
</script>