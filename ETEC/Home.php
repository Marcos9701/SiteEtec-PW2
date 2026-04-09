<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ETEC - Início</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f4f4f4;
}

/* HEADER */
header {
    background: #b20000;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* HERO */
.hero {
    height: 350px;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1523240795612-9a054b0db644');
    background-size: cover;
    background-position: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color:white;
    text-align: center;

    animation: fadeDown 1.2s ease;
}

.hero h2 {
    font-size: 36px;
}

.hero p {
    margin-top: 10px;
}

/* CONTAINER */
.container {
    max-width: 1100px;
    margin: auto;
    padding: 60px 20px;
}

.container h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* TEXTO */
.text-box {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    line-height: 1.6;
    color: #444;
    font-size: 17px;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

/* ANIMAÇÃO */
.reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s ease;
}

.reveal.active {
    opacity: 1;
    transform: translateY(0);
}

/* CARD */
.card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-12px) scale(1.02);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.card-content {
    padding: 20px;
}

/* FOOTER */
footer {
    background: #111;
    color: white;
    text-align: center;
    padding: 25px;
}

/* KEYFRAMES */
@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<header>
    <h1>ETEC Escola Técnica</h1>

        <span class="menu-toggle" onclick="toggleMenu()">☰</span>

    <nav>
        <ul id="menu">
            <li><a href="Sobre.php">Sobre</a></li>
            <li><a href="Cursos.php">Cursos</a></li>
            <li><a href="Contato.php">Contato</a></li>
            <li><a href="Gestão.php">Gestão</a></li>
            <li><a href="Cadastro.php">Cadastro</a></li>
        </ul>
    </nav>

</header>

<!-- HERO -->
<section class="hero">
    <h2>Construa seu Futuro</h2>
    <p>Educação técnica de qualidade</p>
</section>

<!-- TEXTO SOBRE A ETEC -->
<section class="container reveal">
    <h2>Sobre a ETEC</h2>

    <div class="text-box">
        <p>
            As Escolas Técnicas Estaduais (ETECs) são instituições públicas de ensino que oferecem formação de qualidade nas mais diversas áreas profissionais. 
            Reconhecidas pela excelência no ensino técnico, as ETECs preparam os alunos tanto para o mercado de trabalho quanto para o ingresso no ensino superior. 
            Com uma estrutura moderna, professores qualificados e foco na prática, a ETEC se destaca como uma das melhores opções de educação gratuita no estado de São Paulo.
        </p>
    </div>
</section>

<!-- DESTAQUES -->
<section class="container reveal">
    <h2>Destaques</h2>

    <div class="cards">
        <div class="card reveal">
            <img src="https://images.unsplash.com/photo-1581091215367-59ab6b5dff1c">
            <div class="card-content">
                <h3>Infraestrutura</h3>
                <p>Laboratórios modernos.</p>
            </div>
        </div>

        <div class="card reveal">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7">
            <div class="card-content">
                <h3>Professores</h3>
                <p>Equipe qualificada.</p>
            </div>
        </div>

        <div class="card reveal">
            <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d">
            <div class="card-content">
                <h3>Empregabilidade</h3>
                <p>Alta taxa de emprego.</p>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© <?php echo date('Y'); ?> ETEC</p>
</footer>

<script>
function revealOnScroll() {
    const reveals = document.querySelectorAll('.reveal');

    reveals.forEach(element => {
        const windowHeight = window.innerHeight;
        const elementTop = element.getBoundingClientRect().top;
        const visible = 100;

        if (elementTop < windowHeight - visible) {
            element.classList.add('active');
        }
    });
}

window.addEventListener('scroll', revealOnScroll);
</script>

</body>
</html>