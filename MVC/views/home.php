
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Page d'accueil</title>
    <meta name="description" content="Accueil" />
    <meta name="author" content="E.Saunier, H.Reda, F.Adame" />

    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/global.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/cards.css">



  </head>

<header>

  <div class="header-top">
    <a href="<?= BASE_PATH ?>/index.php?controller=home" class="logo">
        <img src="<?= BASE_PATH ?>/assets/img/logo/GoonFlix.png" alt="Logo">
    </a>



    <!-- ############ bouton a droites ################# -->

    <div class="user-actions">

    <?php if (!isset($_SESSION['user'])): ?>

        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=login" class="btn connexion">
            Connexion
        </a>
        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=register" class="btn inscription">
            Inscription
        </a>

    <?php else: ?>

        <?php $role = $_SESSION['user']['role']; ?>

        <?php if ($role === 'utilisateur'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=favori" class="btn btnFavoris">
                ❤ Favoris
            </a>
            <a href="<?= BASE_PATH ?>/index.php?controller=liste" class="btn btnList">
                ➕ Ma liste
            </a>

        <?php elseif ($role === 'bibliothecaire'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=admin&action=bd" class="btn btnBD">
                📚 BD
            </a>

        <?php elseif ($role === 'admin'): ?>
            <a href="<?= BASE_PATH ?>/index.php?controller=admin&action=users" class="btn btnUsers">
                👥 Users
            </a>
            <a href="<?= BASE_PATH ?>/index.php?controller=bd" class="btn btnBD">
                📚 BD
            </a>
        <?php endif; ?>

        <a href="<?= BASE_PATH ?>/index.php?controller=auth&action=logout" class="btn btnLogout">
            Déconnexion
        </a>

    <?php endif; ?>

    </div>





    <div class="menu-toggle" id="menu-toggle">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>



  <form class="search-header" method="GET" action="../public/index.php">
    <input type="text" name="searchTerm" placeholder="Rechercher...">
    <input type="hidden" name="controller" value="search">

  </form>

  <nav id="nav">
    <a href="<?= BASE_PATH ?>/index.php?controller=nouveaute">Nouveautés</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=top">Top</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=selection">Sélection</a>
    <a href="<?= BASE_PATH ?>/index.php?controller=catalogue">Catalogue</a>
  </nav>

</header>

  <body>


<!-- Overlay -->
<div class="search-overlay" id="searchOverlay"></div>

    <main>
      <section>
        <img src="" alt="" />
        <h2>Nouveautés</h2>
        <p>Une suite d'images qui présente les nouveautés</p>

        <!-- Cards -->

        <div class="scroll-wrapper">
          <button class="scroll-btn left">⟨</button>

          <div class="container" id="cardContainer">
            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('../img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>

            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('./img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>

            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('./img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>

            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('./img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>

            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('./img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>
            
            <div class="contSolo">
              <div class="card">
                <div class="front" style="background-image: url('./img/sneakyGolem.png')">
                  <h1>Sneaky Golem</h1>
                  <p>⭐️⭐️⭐️⭐️</p>
                </div>
                <div class="back">
                  <h1>Golem du Sheytannnn</h1>
                  <p>Gerar Depardjo</p>
                  <p>⭐️⭐️⭐️⭐️</p>
                  <p>1h43</p>
                  <p>PEGI 18</p>
                  <p>2025</p>
                  <button>Voir plus</button>
                </div>
              </div>
            </div>
            


            <!-- Duplique d'autres .card ici -->
          </div>

          <button class="scroll-btn right">⟩</button>
        </div>

        


      </section>
      <section>
        <img src="" alt="" />
        <h3>Sélection</h3>
        <h4>Pareil mais avec des thèmes d'actualité</h4>
      </section>
      <section>
        <img src="" alt="" />
        <h3>Sélection</h3>
        <h4>Pareil mais avec des thèmes d'actualité</h4>
      </section>
      <section>
        <img src="" alt="" />
        <h3>Sélection</h3>
        <h4>Pareil mais avec des thèmes d'actualité</h4>
      </section>
    </main>
    <footer>Saunier Enora, Halim Reda, Fakir Adame, 03/10/2025</footer>
    <script src="../js/toggleScript.js"></script>
    <script src="../../global/global.js"></script>
    <script src="../js/container.js"></script>

  </body>
</html>
