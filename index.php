<?php
    // Notification d'envoi du formulaire si retour de contact-process.php
    $status = $_GET['status'] ?? '';

    // Toujours placer le démarrage de session à la ligne 1 sans espace avant
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_start();
    }

    // Génération du token CSRF
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
?>
<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacance Musique (VAM) - Stage & Ateliers Musique</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0v4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="asset/js/main.js" defer></script>

    <!-- 1. CSS de Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- (Optionnel) Icônes Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Importation de la police Fredoka depuis Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Configuration Tailwind unique -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#1E3A8A',   // Bleu foncé
                            secondary: '#ffbd00', // Orange / Or
                            accent: '#3B82F6'    // Bleu vif
                        }
                    },
                    fontFamily: {
                        sans: ['Fredoka', 'sans-serif'], // Définit Fredoka comme police par défaut
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    },
                    animation: {
                        fadeInUp: 'fadeInUp 0.6s ease-out forwards',
                        float: 'float 3s ease-in-out infinite',
                    }
                }
            }
        }
    </script>

    <style>
        [data-animate] {
            opacity: 0;
            transform: translateY(20px);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <!-- Header fixe -->
    <header id="main-header" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-transparent text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- 1. GAUCHE : Logo -->
            <div class="flex items-center shrink-0">
                <a href="index.php" class="flex items-center">
                    <img src="asset/img/logo.png" alt="Logo Vacance Musique (VAM)" class="h-[7rem] w-auto transition-all duration-300">
                </a>
            </div>

            <!-- 2. MILIEU : Navigation Desktop -->
            <nav class="hidden lg:flex items-center space-x-6 font-medium">
                <a href="#accueil" class="hover:text-amber-400 transition">Accueil</a>
                <a href="#a-propos" class="hover:text-amber-400 transition">À propos</a>
                <a href="#formation" class="hover:text-amber-400 transition">Formation</a>
                <a href="#galerie" class="hover:text-amber-400 transition">Galerie</a>
                <a href="#contact" class="hover:text-amber-400 transition">Contact</a>
            </nav>

            <!-- 3. DROITE : Téléphone + Bouton (ml-auto collera le bloc à droite vers le burger) -->
            <div class="hidden md:flex items-center space-x-4 shrink-0 ml-auto lg:ml-0">
                <!-- Numéro avec icône -->
                <a href="tel:+2250789391694" class="flex items-center gap-2 text-sm font-medium hover:text-amber-400 transition">
                    <i class="fas fa-phone-alt text-xs text-[#ffbd00]"></i>
                    <span>+225 07 89 39 16 94</span>
                </a>

                <!-- Bouton CTA -->
                <a href="https://api.whatsapp.com/send?phone=2250000000000&text=Bonjour,%20je%20souhaite%20obtenir%20des%20informations%20sur%20Vacance%20Musique." class="inline-flex items-center gap-2.5 bg-gradient-to-r from-[#FFB800] via-[#FF9900] to-[#FF5500] hover:from-[#FF9900] hover:via-[#FF5500] hover:to-[#DD2200] text-white font-medium text-sm px-4 py-2 rounded-full shadow-[0_4px_20px_rgba(255,140,0,0.45)] hover:shadow-[0_4px_25px_rgba(255,85,0,0.65)] transition-all duration-500"
                    target="_blank" 
                    rel="noopener noreferrer">
                    <svg class="w-5 h-5 fill-white shrink-0" viewBox="0 0 24 24">
                        <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                        <circle cx="4" cy="19" r="1.5"/>
                        <path d="M19 2L19.75 4.25L22 5L19.75 5.75L19 8L18.25 5.75L16 5L18.25 4.25L19 2Z"/>
                    </svg>
                    <span>Inscrire mon enfant</span>
                </a>
            </div>

            <!-- Bouton Menu Mobile (déclenché dès `lg:hidden`) -->
            <button id="menu-btn" class="lg:hidden text-current focus:outline-none p-2 shrink-0" aria-label="Menu principal">
                <svg id="icon-open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg id="icon-close" class="w-8 h-8 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden lg:hidden bg-slate-900/95 backdrop-blur-md text-white border-t border-white/10 px-4 pt-3 pb-6 space-y-3 shadow-lg">
            <a href="#accueil" class="block py-2 hover:text-amber-400 font-medium">Accueil</a>
            <a href="#services" class="block py-2 hover:text-amber-400 font-medium">Programmes</a>
            <a href="#a-propos" class="block py-2 hover:text-amber-400 font-medium">À propos</a>
            <a href="#portfolio" class="block py-2 hover:text-amber-400 font-medium">Réalisations</a>
            <a href="#contact" class="block py-2 hover:text-amber-400 font-medium">Contact</a>
            
            <div class="pt-4 border-t border-white/10 flex flex-col gap-3 md:hidden">
                <a href="" class="flex items-center gap-3 text-sm font-semibold text-amber-400">
                    <i class="fas fa-phone-alt"></i>
                    <span>+225 00 00 00 00 00</span>
                </a>
                <a href="https://api.whatsapp.com/send?phone=2250000000000&text=Bonjour,%20je%20souhaite%20obtenir%20des%20informations%20sur%20Vacance%20Musique." 
                target="_blank" 
                rel="noopener noreferrer" 
                class="block text-center bg-brand-secondary hover:bg-amber-600 text-slate-900 font-bold py-3 rounded-xl shadow-md transition">
                    Inscrire mon enfant
                </a>
            </div>
        </div>
    </header>

    <main class="">
        <!-- 1. Section Accueil -->
        <section id="accueil" class="relative min-h-screen flex items-center bg-slate-900 text-white overflow-hidden">
            
            <!-- Image de fond (couvre 100% de la surface) -->
            <img 
                src="asset/img/bg.png" 
                alt="Enfant jouant du synthétiseur avec un casque" 
                class="absolute inset-0 w-full h-full object-cover object-[75%_center] sm:object-center"
            >

            <!-- Overlay dégradé sombre (de gauche vers la droite pour faire ressortir le texte blanc) -->
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950/60 via-slate-950/50 to-transparent"></div>

            <!-- Contenu du Hero -->
            <div class="relative z-10 max-w-7xl mx-auto px-6 top-5 lg:px-12 w-full pt-28 pb-16">
                <!-- Alignement : texte centré par défaut (mobile), aligné à gauche sur desktop (lg) -->
                <div class="space-y-6 text-center lg:text-left mx-auto">

                    <!-- Titre principal -->
                    <h1 class="text-4xl md:text-6xl lg:text-[4rem] lg:text-start font-sans font-black text-white leading-[1.15] tracking-tight drop-shadow-md">
                        Révélez le talent <br> musical de vos enfants
                    </h1>

                    <p class="lg:text-left lg:text-xl leading-relaxed py-2">
                        Un accompagnement musical bienveillant,<br> adapté au rythme  de chaque élève pour  développer <br><span class="text-amber-400 font-medium">créativité</span>,  sa <span class="text-amber-400 font-medium">confiance</span> et sa <span class="text-amber-400 font-medium">passion du jeu</span>.
                    </p>

                    <div class="flex flex-col sm:flex-row md:flex-wrap lg:flex-nowrap items-center justify-center lg:justify-start gap-3">
                        <!-- Badge 1 -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900/60 border border-slate-700/60 backdrop-blur-sm text-white text-sm font-medium shrink-0">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Dès 4 ans (Éveil & Cursus)</span>
                        </div>

                        <!-- Badge 2 -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900/60 border border-slate-700/60 backdrop-blur-sm text-white text-sm font-medium shrink-0">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Professeurs de Conservatoire</span>
                        </div>

                        <!-- Badge 3 -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-900/60 border border-slate-700/60 backdrop-blur-sm text-white text-sm font-medium shrink-0">
                            <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Cours 100% pratique </span>
                        </div>
                    </div>

                    <!-- Zone d'actions / Boutons : centrés sur mobile, alignés à gauche sur desktop -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-5 pt-4">
                        <!-- Bouton 1 : Orange principal -->
                        <a href="#formation" class="inline-flex items-center gap-2.5 bg-gradient-to-r from-[#FFB800] via-[#FF9900] to-[#FF5500] hover:from-[#FF9900] hover:via-[#FF5500] hover:to-[#DD2200] text-white font-medium text-sm px-4 py-2 rounded-full shadow-[0_4px_20px_rgba(255,140,0,0.45)] hover:shadow-[0_4px_25px_rgba(255,85,0,0.65)] transition-all duration-500">
                            Découvrir les ateliers
                        </a>

                        <!-- Bouton 2 : Secondaire avec Icône -->
                        <a href="#contact" class="inline-flex items-center gap-2 ring-2 ring-[#FF9900] text-white font-medium text-sm px-4 py-2 rounded-full shadow-[0_4px_20px_rgba(255,140,0,0.45)] hover:transform hover:-translate-y-[0.2rem] transition-all duration-300">
                            <svg class="w-5 h-5 fill-white shrink-0" viewBox="0 0 24 24">
                                <path d="M12 0L14.59 9.41L24 12L14.59 14.59L12 24L9.41 14.59L0 12L9.41 9.41L12 0Z"/>
                                <circle cx="4" cy="19" r="1.5"/>
                                <path d="M19 2L19.75 4.25L22 5L19.75 5.75L19 8L18.25 5.75L16 5L18.25 4.25L19 2Z"/>
                            </svg>
                            <span>Inscrire mon enfant</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 2. Section À Propos -->
            <section id="a-propos" class="relative bg-slate-50 py-20 text-slate-800 overflow-hidden">
                <!-- 1. Cercles lumineux de fond -->
                <div class="absolute top-10 left-10 w-72 h-72 bg-amber-200/40 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-10 left-10 w-96 h-96 bg-blue-200/35 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-10 right-10 w-96 h-96 bg-blue-200/35 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-10 right-10 w-72 h-72 bg-amber-200/40 rounded-full blur-3xl pointer-events-none"></div>

                <!-- 2. Notes de musique animées dans des directions différentes -->
                <!-- Descend et monte (Animation normale) -->
                <div class="absolute top-1/2 right-1/4 text-amber-500/10 text-8xl pointer-events-none animate-bounce select-none">
                    <i class="bi bi-music-note-beamed"></i>
                </div>

                <!-- Monte et descend (Animation inversée + délai) -->
                <div class="absolute bottom-1/4 top-10 left-[30rem] text-emerald-500/20 text-5xl pointer-events-none animate-float [animation-direction:reverse] [animation-delay:200ms] select-none">
                    <i class="bi bi-music-note-beamed"></i>
                </div>

                <!-- Pulsation (Agrandit / Réduit) -->
                <div class="absolute bottom-1/4 left-10 text-red-500/20 text-5xl pointer-events-none animate-float  select-none">
                    <i class="bi bi-music-note"></i>
                </div>

                <!-- Monte et descend (Animation inversée + léger décalage) -->
                <div class="absolute top-10 right-10 text-orange-500/30 text-4xl pointer-events-none animate-float [animation-direction:reverse] [animation-delay:500ms] select-none">
                    <i class="bi bi-music-note"></i>
                </div>

                <div class="relative max-w-7xl mx-auto px-6 lg:px-12 z-10">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                        
                        <!-- Colonne Gauche : Contenu Texte -->
                        <div class="space-y-6">
                            <!-- Badge d'en-tête -->
                            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-100/70 text-blue-700 text-xs font-medium tracking-wide uppercase">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>À propos de la VAM</span>
                            </div>

                            <!-- Grand Titre -->
                            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                                Une formation pensée pour faire aimer la musique, <span class="bg-gradient-to-r from-[#FFB800] via-[#FF9900] to-[#FF5500] bg-clip-text text-transparent font-black">durablement.</span>
                            </h2>

                            <!-- Paragraphe descriptif -->
                            <p class="text-slate-600 text-base leading-relaxed">
                                Fondée avec la conviction que chaque enfant porte en lui une sensibilité artistique unique, <strong class="text-slate-800 font-semibold">Vacance Musique</strong> propose une méthode moderne, bienveillante et stimulante. Ici, pas de solfège rébarbatif ni de pression inutile : la théorie s'apprend les doigts sur l'instrument, dans la joie et le partage.
                            </p>

                            <!-- Grille des 2 cartes avantages -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                <!-- Carte 1 -->
                                <div class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-100 shadow-sm flex items-start gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-amber-100/80 flex items-center justify-center text-amber-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-slate-900 text-sm">Pédagogie positive</h3>
                                        <p class="text-slate-500 text-xs mt-0.5 leading-snug">Encouragement continu, respect du rythme de chaque élève et valorisation des progrès.</p>
                                    </div>
                                </div>

                                <!-- Carte 2 -->
                                <div class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl border border-slate-100 shadow-sm flex items-start gap-3.5">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100/80 flex items-center justify-center text-blue-600 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-slate-900 text-sm">Moniteurs diplômés</h3>
                                        <p class="text-slate-500 text-xs mt-0.5 leading-snug">Musiciens issus des Conservatoires Nationaux et formés à la pédagogie enfantine.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Zone CTA bas de section -->
                            <div class="pt-4 flex flex-wrap items-center gap-4 text-xs font-medium text-slate-500">
                                <a href="#contact" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-md transition-all">
                                    Découvrir les formations
                                </a>
                                <div class="flex items-center gap-2">
                                    <span>100% gratuit</span>
                                    <span>•</span>
                                    <span>Instruments mis à disposition</span>
                                </div>
                            </div>
                        </div>

                        <!-- Colonne Droite : Visuel & Badges overlay -->
                        <div class="relative">
                            <div class="relative grid grid-cols-2 gap-4 sm:gap-6 items-center">

                                <!-- Colonne Gauche (Décalée vers le haut) -->
                                <div class="space-y-4 sm:space-y-6 -translate-y-4">
                                    <div class="overflow-hidden rounded-2xl shadow-xl bg-slate-100 aspect-square">
                                        <img src="asset/img/B.jpg" alt="Jeune homme jouant de la basse" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </div>
                                    <div class="overflow-hidden rounded-2xl shadow-xl bg-slate-100 aspect-square">
                                        <img src="asset/img/A.jpg" alt="Petite fille qui chante dans un micro" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </div>
                                </div>

                                <!-- Colonne Droite (Décalée vers le bas) -->
                                <div class="space-y-4 sm:space-y-6 translate-y-4">
                                    <div class="overflow-hidden rounded-2xl shadow-xl bg-slate-100 aspect-square">
                                        <img src="asset/img/D.jpg" alt="Enfant jouant de la batterie" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </div>
                                    <div class="overflow-hidden rounded-2xl shadow-xl bg-slate-100 aspect-square">
                                        <img src="asset/img/C.jpg" alt="Jeune fille au synthétiseur" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                                    </div>
                                </div>

                            </div>

                            <!-- Badge d'Avis positionné en bas à gauche -->
                            <div class="absolute -bottom-12 -left-4 sm:left-6 bg-white p-2 px-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3 animate-float z-20">
                                <div class="bg-amber-400 text-slate-950 font-black text-lg px-2.5 py-1 rounded-lg flex items-center gap-1">
                                    <svg class="w-4 h-4 fill-current text-slate-950" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span>4.9</span>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 text-xs leading-none">Note moyenne des parents</p>
                                    <p class="text-slate-400 text-[11px] mt-1">+120 avis certifiés</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <!-- Section Statistiques -->
            <section class="relative py-10 bg-slate-50/50 overflow-hidden">
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-5">
                    <div class="rounded-3xl p-8 sm:p-12" data-animate>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center divide-y sm:divide-y-0 sm:divide-x divide-slate-200/60">
                            
                            <!-- Stat 1 -->
                            <div class="pt-6 sm:pt-0">
                                <p class="text-4xl sm:text-5xl font-black text-amber-500 tracking-tight">
                                    <span class="counter" data-target="250">0</span>+
                                </p>
                                <h3 class="text-slate-900 font-bold text-base sm:text-lg mt-2">Élèves épanouis chaque année</h3>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1">De 4 à 18 ans</p>
                            </div>

                            <!-- Stat 2 -->
                            <div class="pt-6 sm:pt-0">
                                <p class="text-4xl sm:text-5xl font-black text-amber-500 tracking-tight">
                                    <span class="counter" data-target="8">0</span>+
                                </p>
                                <h3 class="text-slate-900 font-bold text-base sm:text-lg mt-2">Années d'excellence</h3>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1">Pédagogie reconnue</p>
                            </div>

                            <!-- Stat 3 -->
                            <div class="pt-6 sm:pt-0">
                                <p class="text-4xl sm:text-5xl font-black text-amber-500 tracking-tight">
                                    <span class="counter" data-target="12">0</span>
                                </p>
                                <h3 class="text-slate-900 font-bold text-base sm:text-lg mt-2">Professeurs diplômés</h3>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1">Conservatoires & scènes</p>
                            </div>

                            <!-- Stat 4 -->
                            <div class="pt-6 sm:pt-0">
                                <p class="text-4xl sm:text-5xl font-black text-amber-500 tracking-tight">
                                    <span class="counter" data-target="30">0</span>+
                                </p>
                                <h3 class="text-slate-900 font-bold text-base sm:text-lg mt-2">Concerts & projets par an</h3>
                                <p class="text-slate-500 text-xs sm:text-sm mt-1">Expérience de la scène</p>
                            </div>

                        </div>
                    </div>
                </div>
            </section>

            <!-- Section Les 4 piliers de notre engagement -->
            <section class="w-full relative bg-fixed bg-cover bg-center py-20 px-4 sm:px-6 lg:px-8 bg-[url('https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1920')] overflow-hidden">
                
                <!-- Overlay sombre pour la lisibilité du texte -->
                <div class="absolute inset-0 bg-slate-900/80 backdrop-blur-[2px]"></div>

                <!-- Éléments décoratifs lumineux en arrière-plan -->
                <div class="absolute -top-20 right-10 w-96 h-96 bg-amber-500/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-10 left-10 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute top-30 left-12 text-amber-400/10 text-9xl pointer-events-none animate-float select-none"><i class="fa-solid fa-guitar"></i></div>
                <div class="absolute bottom-5 right-16 text-orange-400/10 text-8xl pointer-events-none animate-float select-none"><i class="fa-solid fa-headphones"></i></div>

                <div class="relative max-w-7xl mx-auto z-10">
                    
                    <!-- En-tête de section -->
                    <div class="text-center mb-16" data-animate>
                        <h2 class="text-3xl sm:text-4xl font-black text-white">
                            Pourquoi nous faire <span class="bg-gradient-to-r from-amber-300 via-amber-400 to-orange-500 bg-clip-text text-transparent">confiance</span> ?
                        </h2>
                        <p class="text-slate-200 mt-3 text-base sm:text-lg">Chaque cours est structuré pour développer l'écoute, le plaisir du jeu et l'affirmation de soi.</p>
                    </div>

                    <!-- Grille des 4 piliers -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        
                        <!-- Carte 1 -->
                        <div class="bg-white/95 backdrop-blur-md p-8 rounded-3xl border border-white/20 shadow-xl hover:shadow-2xl transition flex flex-col justify-between" data-animate>
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">01</span>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-900 mb-3 leading-snug">Apprentissage adapté aux enfants</h3>
                                <p class="text-amber-600 font-medium text-sm mb-3">Une pédagogie conçue pour respecter le rythme et l'âge de chaque élève.</p>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6">Fini l'apprentissage rigide et rébarbatif : nous combinons rigueur technique et plaisir de jouer dès le premier cours.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-emerald-600">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>100% Personnalisé</span>
                            </div>
                        </div>

                        <!-- Carte 2 -->
                        <div class="bg-white/95 backdrop-blur-md p-8 rounded-3xl border border-white/20 shadow-xl hover:shadow-2xl transition flex flex-col justify-between" data-animate>
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">02</span>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-900 mb-3 leading-snug">Des moniteurs passionnés & diplômés</h3>
                                <p class="text-amber-600 font-medium text-sm mb-3">Des enseignants expérimentés qui transmettent leur passion avec patience.</p>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6">Issus des plus grands conservatoires et formés à la pédagogie positive de l'enfance.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-emerald-600">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>12 Enseignants d'élite</span>
                            </div>
                        </div>

                        <!-- Carte 3 -->
                        <div class="bg-white/95 backdrop-blur-md p-8 rounded-3xl border border-white/20 shadow-xl hover:shadow-2xl transition flex flex-col justify-between" data-animate>
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                                        <i class="fa-solid fa-music"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">03</span>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-900 mb-3 leading-snug">Une approche 100% vivante & pratique</h3>
                                <p class="text-amber-600 font-medium text-sm mb-3">L'enfant apprend en jouant, en pratiquant et en participant à des projets.</p>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6">Instruments réels dès 4 ans, ateliers, enregistrements studio et concerts sur de vraies scènes.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-emerald-600">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Jeu dès J1</span>
                            </div>
                        </div>

                        <!-- Carte 4 -->
                        <div class="bg-white/95 backdrop-blur-md p-8 rounded-3xl border border-white/20 shadow-xl hover:shadow-2xl transition flex flex-col justify-between" data-animate>
                            <div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                                        <i class="fa-solid fa-heart-pulse"></i>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-full">04</span>
                                </div>
                                <h3 class="text-xl font-semibold text-slate-900 mb-3 leading-snug">Développer l'épanouissement & la confiance</h3>
                                <p class="text-amber-600 font-medium text-sm mb-3">La musique développe la concentration, la motricité et l'estime de soi.</p>
                                <p class="text-slate-500 text-sm leading-relaxed mb-6">Renforce les capacités cognitives et l'assurance orale de l'enfant dans un cadre valorisant.</p>
                            </div>
                            <div class="pt-4 border-t border-slate-100 flex items-center gap-2 text-xs font-semibold text-emerald-600">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>+85% d'assurance perçue</span>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
            
        <!--fin apropo section-->

        <!-- Section Formations Musicales -->
        <section  id="formation" class="bg-amber-50/20 py-20 px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-7xl mx-auto">
                
                <!-- En-tête de section -->
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                    <div>
                        <!-- Badge / Chip -->
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold tracking-wide uppercase mb-4">
                            <i class="fa-solid fa-wand-magic-sparkles text-amber-600"></i>
                            <span>Cursus & Disciplines</span>
                        </div>
                        
                        <!-- Titre & Description -->
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                            Nos formations <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">musicales</span>
                        </h2>
                        <p class="text-slate-600 mt-3 text-base sm:text-lg max-w-2xl">
                            Des parcours d'apprentissage pensés pour éveiller la sensibilité, perfectionner la technique et partager le plaisir du jeu en scène.
                        </p>
                    </div>

                    <!-- Lien de conseil -->
                    <a href="#contact" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-medium text-sm whitespace-nowrap transition">
                        <span>Besoin d'un conseil pour choisir ?</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Grille des Cartes de Formations -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <!-- Carte 1 : Piano & Claviers -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1552422535-c45813c61732?auto=format&fit=crop&w=800&q=80" alt="Piano & Claviers" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 5 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Tous</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-bold text-white">Piano & Claviers</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    CLASSIQUE, MUSIQUES DE FILMS, JAZZ & POP CONTEMPORAINE
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Apprentissage ludique et structuré du piano : posture naturelle, déchiffrage rapide et jeu à deux mains dès les premières semaines.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>30 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel ou Duo complice</span></div>
                        </div>
                    </div>

                    <!-- Carte 2 : Guitare Acoustique & Électrique -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=800&q=80" alt="Guitare Acoustique & Électrique" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 6 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Débutant</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-bold text-white">Guitare Acoustique & Électrique</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    FOLK, CLASSIQUE, ROCK, FINGERPICKING & MUSIQUES ACTUELLES
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Découverte des accords, de la rythmique et du jeu solo sur des instruments adaptés à la taille des enfants (1/2, 3/4 et 4/4).
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>30 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel ou Atelier 3 élèves</span></div>
                        </div>
                    </div>

                    <!-- Carte 3 : Chant & Technique Vocale -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80" alt="Chant & Technique Vocale" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 6 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Tous</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-bold text-white">Chant & Technique Vocale</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    RESPIRATION, JUSTESSE, COMÉDIE MUSICALE & CHŒUR POP
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Libérer sa voix sans forcer : travail du souffle, de la résonance, de la justesse et de l'expression scénique dans la joie.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>45 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel ou Chœur d'enfants</span></div>
                        </div>
                    </div>

                    <!-- Carte 4 : Batterie & Percussions -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1519892300165-cb5542fb47c7?auto=format&fit=crop&w=800&q=80" alt="Batterie & Percussions" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 6 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Tous</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-bold text-white">Batterie & Percussions</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    RYTHME, INDÉPENDANCE, ROCK, FUNK & GROOVE
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Développement de l'indépendance des membres, du sens du tempo et accompagnement sur des morceaux modernes dès les premiers cours.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>30 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel</span></div>
                        </div>
                    </div>

                    <!-- Carte 5 : MAO & Production Musicale -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=800&q=80" alt="MAO & Production Musicale" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 10 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Intermédiaire</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-bold text-white">MAO & Création Numérique</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    COMPOSITION, BEATMAKING, MIXAGE & ENREGISTREMENT
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Initiation au travail sur DAW, création de beats, composition assistée par ordinateur et enregistrement de ses propres morceaux.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>45 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel ou Atelier Duo</span></div>
                        </div>
                    </div>

                    <!-- Carte 6 : Flûte & Instruments à Vent -->
                    <div class="bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-md transition flex flex-col justify-between" data-animate>
                        <div>
                            <div class="relative h-64 bg-slate-900 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1507838153414-b4b713384a76?auto=format&fit=crop&w=800&q=80" alt="Flûte & Instruments à Vent" class="w-full h-full object-cover opacity-85 hover:scale-105 transition duration-500">
                                <div class="absolute top-4 left-4 right-4 flex justify-between items-center">
                                    <span class="bg-amber-400 text-slate-950 font-bold text-xs px-3 py-1 rounded-full">Dès 6 ans</span>
                                    <span class="bg-white/90 backdrop-blur-sm text-slate-800 font-semibold text-xs px-3 py-1 rounded-full">Tous</span>
                                </div>
                                <h3 class="absolute bottom-4 left-6 right-6 text-2xl font-black text-white">Flûte & Instruments à Vent</h3>
                            </div>
                            <div class="p-6">
                                <p class="text-amber-600 font-bold text-xs tracking-wider uppercase mb-3">
                                    FLÛTE À BEC, TRAVERSIÈRE, SOUFFLE & EXPRESSION
                                </p>
                                <p class="text-slate-600 text-sm leading-relaxed">
                                    Maîtrise du souffle, travail du son et de la sonorité à travers un répertoire varié allant du classique aux mélodies populaires.
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 border-t border-slate-200/60 flex items-center gap-4 text-xs font-semibold text-slate-500">
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-clock"></i><span>30 min</span></div>
                            <span>•</span>
                            <div class="flex items-center gap-1.5"><i class="fa-regular fa-user"></i><span>Individuel ou Petit groupe</span></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Section Galerie & Moments Inoubliables -->
        <section id="galerie" class="bg-white py-20 px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-7xl mx-auto">
                
                <!-- En-tête -->
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold tracking-wide uppercase mb-4">
                        <i class="fa-solid fa-camera text-amber-600"></i>
                        <span>La vie à l'école</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                        Galerie & <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">moments inoubliables</span>
                    </h2>
                    <p class="text-slate-600 mt-3 text-base sm:text-lg">
                        Plongez dans le quotidien joyeux et inspirant de nos cours, de nos ateliers d'ensemble et des concerts sur scène.
                    </p>
                </div>

                <!-- Filtres -->
                <div class="flex flex-wrap items-center justify-center gap-2 sm:gap-3 mb-12" id="gallery-filters">
                    <button data-filter="all" class="filter-btn px-5 py-2.5 rounded-full bg-slate-900 text-white font-semibold text-sm transition shadow-sm hover:bg-slate-800">
                        Tous les moments
                    </button>
                    <button data-filter="cours" class="filter-btn px-5 py-2.5 rounded-full bg-slate-100 text-slate-700 font-semibold text-sm transition hover:bg-slate-200">
                        Les cours
                    </button>
                    <button data-filter="concerts" class="filter-btn px-5 py-2.5 rounded-full bg-slate-100 text-slate-700 font-semibold text-sm transition hover:bg-slate-200">
                        Concerts & Scènes
                    </button>
                    <button data-filter="repetitions" class="filter-btn px-5 py-2.5 rounded-full bg-slate-100 text-slate-700 font-semibold text-sm transition hover:bg-slate-200">
                        Répétitions
                    </button>
                </div>

                <!-- Layout 1 : Mode "Tous les moments" (Mise en page Asymétrique) -->
                <div id="layout-all" class="gallery-layout grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Grande Carte Gauche -->
                    <div data-category="concerts" class="lg:col-span-6 relative group rounded-3xl overflow-hidden h-96 lg:h-[500px] shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj7-1.fna.fbcdn.net/v/t39.30808-6/546897214_633130196525009_6728872584274461538_n.jpg?stp=dst-jpg_tt6&cstp=mx1040x694&ctp=s1040x694&_nc_cat=111&ccb=1-7&_nc_sid=127cfc&_nc_ohc=8-kGInVjlcIQ7kNvwGlRkRk&_nc_oc=AdqObjD0qdycQ917RYVLIpsccfed8_JG4HvFFAmGDN2DdJvTJYZISQ6Du_NCz0eF4JE&_nc_zt=23&_nc_ht=scontent.fabj7-1.fna&_nc_gid=iWsXvzKgGZTPnFOAdfqLqg&_nc_ss=7a2a8&oh=00_AQEE6TDd2A0rD7XU1rjXCiv38-m4KtQBUE4oy54kbxk-ZQ&oe=6A93F0F7" alt="Spectacles et concert" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3.5 py-1.5 rounded-full">Spectacles</span>
                        <div class="absolute bottom-6 left-6 right-6 text-white">
                            <h3 class="text-2xl font-semibold mb-1">Grand concert de fin d'année</h3>
                            <p class="text-slate-300 text-sm">Nos élèves réunis sur la grande scène pour une représentation mémorable devant plus de 300 personnes.</p>
                        </div>
                    </div>

                    <!-- Grille Droite (4 cartes) -->
                    <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div data-category="cours" class="relative group rounded-3xl overflow-hidden h-60 sm:h-[238px] shadow-sm hover:shadow-md transition duration-300">
                            <img src="https://scontent.fabj7-1.fna.fbcdn.net/v/t39.30808-6/528029860_602493032922059_5805122559658325772_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1368&ctp=s2048x1368&_nc_cat=109&ccb=1-7&_nc_sid=127cfc&_nc_ohc=yNoKqoArNEgQ7kNvwH8WFHg&_nc_oc=Ado5edUD_65MNh_h2WhWq3E4Iyb57HHeJmCJnXUmqkBnZ420msYVH5pxy_ZETq6ybO8&_nc_zt=23&_nc_ht=scontent.fabj7-1.fna&_nc_gid=vsSR-j-bk566BSMPRZOI1w&_nc_ss=7b2a8&oh=00_AQHV3lgkjQ1nLNkInO6wwueHJ41pD7s8DB22XouDHa1Upg&oe=6A93F0F3" alt="Cours de piano" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                            <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Cours</span>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="text-lg font-semibold">Cours de piano individuel</h3>
                                <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Claire accompagnant une jeune élève de 7 ans sur son premier morceau.</p>
                            </div>
                        </div>

                        <div data-category="repetitions" class="relative group rounded-3xl overflow-hidden h-60 sm:h-[238px] shadow-sm hover:shadow-md transition duration-300">
                            <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/528395533_602493879588641_1441125929879001997_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1582&ctp=s2048x1582&_nc_cat=106&ccb=1-7&_nc_sid=127cfc&_nc_ohc=SlImAD9iK1sQ7kNvwHEj9cr&_nc_oc=AdrVQaLVy-X3xMGdGBWYEi18a3U3jCQjOcsE0z92T8UM-Qyaukw-Qa-uwwYbwtuvrq_9BrEDiuamvn0URey1PN8Q&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=LS_rELZqUmbnmAAc7tUovA&_nc_ss=7b2a8&oh=00_AQGBVSedwY1J1u-y_sSiv-mdChJTgKIkA2RggQhqYbdNiQ&oe=6A93BF34" alt="Répétition" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                            <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Répétitions</span>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="text-lg font-semibold">Répétition de l'atelier </h3>
                                <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Les adolescents ajustent leurs arrangements avec Thomas avant le grand show.</p>
                            </div>
                        </div>

                        <div data-category="ateliers" class="relative group rounded-3xl overflow-hidden h-60 sm:h-[238px] shadow-sm hover:shadow-md transition duration-300">
                            <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/764817887_897030596801633_462728805309426797_n.jpg?stp=dst-jpg_tt6&cstp=mx2000x1500&ctp=s2000x1500&_nc_cat=101&ccb=1-7&_nc_sid=833d8c&_nc_ohc=pTgTDQy4uJYQ7kNvwH2lEhY&_nc_oc=Ado8rss-R2TdKNP9Tf-vn0XYESB43UVyGwopIKnvqozIuj7tl6_oJjj6Z4sU2PN94_2WiISE7vDHsvIy6xyeMAqA&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=Aqnds7FHFhL4nWz2NKA0aQ&_nc_ss=7b2a8&oh=00_AQEdOe1JJrGkL4rnARis_huy74BJxDGh0NXYq_pbwNDY8g&oe=6A93DDFC" alt="Studio" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                            <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Ateliers & Studio</span>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="text-lg font-semibold">Enregistrement Studio</h3>
                                <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Session d'immersion aux techniques d'enregistrement et de mixage vocal.</p>
                            </div>
                        </div>

                        <div data-category="cours" class="relative group rounded-3xl overflow-hidden h-60 sm:h-[238px] shadow-sm hover:shadow-md transition duration-300">
                            <img src="https://scontent.fabj7-1.fna.fbcdn.net/v/t39.30808-6/527211223_602492966255399_4601117779283203111_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1368&ctp=s2048x1368&_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_ohc=TsbMxAjZDPsQ7kNvwEpjU0C&_nc_oc=AdrrRPZZP50wYgYI-7CjRVBZ1v89S-a_P3s6QxXnbmoekZF6I6dPVIZ1s3MjiWF-zMA&_nc_zt=23&_nc_ht=scontent.fabj7-1.fna&_nc_gid=CkOyNf9XDln1L7jSB2BizQ&_nc_ss=7b2a8&oh=00_AQHynSp_shB_TtULUxSOK0CNM8o62j3xEdoXQb0bX5KeRA&oe=6A93BD3A" alt="Cours Guitare" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                            <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Les cours</span>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="text-lg font-semibold">Atelier Guitare acoustique</h3>
                                <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Apprentissage du jeu en groupe et partage d'harmonies entre élèves.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Layout 2 : Mode Filtré (Grille Régulière de 4 colonnes) -->
                <div id="layout-filtered" class="gallery-layout hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- COURS (4 cartes) -->
                    <div data-category="cours" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/518270342_589585687546127_1424087534570670944_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1511&ctp=s2048x1511&_nc_cat=101&ccb=1-7&_nc_sid=127cfc&_nc_ohc=M38EfAw5ndEQ7kNvwGo62QN&_nc_oc=AdrIXr7pzM0DVQIG-f0h8_ql1w7A0Zq1Ijj43kltYqnxTgHu-McklYUMf1ONkfdMego8YOfYTbCmm5kPoZRkSp8V&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=Fc4Y8G95usRo4mGqCFVpOw&_nc_ss=7b2a8&oh=00_AQHLgzrhGpnMCYWGMuVgJ8TLltcHDjPrFWlHPlAFtc5m5g&oe=6A93EF35" alt="Piano" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Cours</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Piano Individuel</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Apprentissage de la posture et déchiffrage rapide.</p>
                        </div>
                    </div>
                    <div data-category="cours" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj7-1.fna.fbcdn.net/v/t39.30808-6/517599734_589019674269395_1644769355737761340_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1591&ctp=s2048x1591&_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_ohc=lHIaw_Qs-R8Q7kNvwGAmPBl&_nc_oc=AdoXRRqiJbR1-cB1SXaethBE7enfBbglYIUdAowYWxgHVrH1No-CZE4CC09c3IChOEk&_nc_zt=23&_nc_ht=scontent.fabj7-1.fna&_nc_gid=vsbX4H-0IzBo7pKXVcFJ-A&_nc_ss=7b2a8&oh=00_AQG9275E8Jc8GfpPEk7nQvq5Rax7zx8V2Abl0IqgJyZaMA&oe=6A93D96E" alt="Guitare" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Cours</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Guitare Acoustique</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Travail des accords et des premières mélodies.</p>
                        </div>
                    </div>
                    <div data-category="cours" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/518376590_589584670879562_6222930411743787605_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1501&ctp=s2048x1501&_nc_cat=107&ccb=1-7&_nc_sid=127cfc&_nc_ohc=VGr40GQpb6sQ7kNvwHrx5Vw&_nc_oc=AdpyiUgFItOxvKN9eHhRoK0AYOrudVDYbPhQKQ3DsXAV_vYTLVYB-3vshmxeq5r44OGy00vmApiBZt1BBY9exetm&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=1FapZ9wgBOP-mf6KnRJn_w&_nc_ss=7b2a8&oh=00_AQFYayivRY0Nwv2-5qX-p8O-Ho_TP_l4mSYoRKILt4rZwA&oe=6A93C63D" alt="Batterie" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Cours</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Batterie & Rythme</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Développement de l'indépendance des membres.</p>
                        </div>
                    </div>
                    <div data-category="cours" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/475780753_468015459703151_8965494252746748248_n.jpg?stp=dst-jpg_tt6&cstp=mx1440x960&ctp=s1440x960&_nc_cat=106&ccb=1-7&_nc_sid=833d8c&_nc_ohc=qGurXxIo4T4Q7kNvwFjZNZp&_nc_oc=Adppf7lfn63s5SwdoTb4V0jHEABJ_idO0fBk1ndA0p6uKyhF6UTcvpth9ffIQBmU6qsbBYj4vsm6qbbinEjFKOav&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=nvuu1GR5xtGwK11RZ7k3_A&_nc_ss=7b2a8&oh=00_AQEcC8JvdhF0kSccy3fNu_ILFvtyHc2B_HqBmAWq_YJMMA&oe=6A93F37D" alt="Chant" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Cours</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Technique Vocale</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Travail de la respiration et de la résonance.</p>
                        </div>
                    </div>

                    <!-- CONCERTS (4 cartes) -->
                    <div data-category="concerts" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/547103711_633130209858341_3173375832062926452_n.jpg?stp=dst-jpg_tt6&cstp=mx1040x694&ctp=s1040x694&_nc_cat=110&ccb=1-7&_nc_sid=127cfc&_nc_ohc=jZ6PKUtIh9AQ7kNvwGJf_os&_nc_oc=Adrk5GCSomYzcTVrJLzIpioOU2S-1YBi7Dk9hYxNf9ZOq4K7YkW-qwdzLzt9oF8NKDC_0uJs3HrvfN_81M2QGt3_&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=FVbkBTt9iL_urO8GDApxaw&_nc_ss=7b2a8&oh=00_AQFKll4tFQfNFgElJJ0gzEEiI17xhSR_0m1HduGkdiRlQw&oe=6A93EEFA" alt="Concert" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Concerts</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-bold">Concert de Fin d'Année</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">La grande scène partagée par l'ensemble des élèves.</p>
                        </div>
                    </div>
                    <div data-category="concerts" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/546630408_633129949858367_6663473390405913160_n.jpg?stp=dst-jpg_tt6&cstp=mx1040x694&ctp=s1040x694&_nc_cat=105&ccb=1-7&_nc_sid=127cfc&_nc_ohc=zTlaCEL9zRQQ7kNvwFPl7yn&_nc_oc=AdqwLk9iTLxgycZVnplWdQbSNd3tQAX5Uug89Fc56XaEb-X0G4LKU7UkcvGBQc5VfzhZNf5y-LcLjthgkrGjXtZO&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=PIPecXGqHT55EmKMvBKUQg&_nc_ss=7b2a8&oh=00_AQFIIXyFhndWGc4KLXSc1EQmkoVmrZs34qSfwK0tK__BCA&oe=6A93D66B" alt="Live" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Concerts</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Session Live Tremplin</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Prestation en conditions réelles devant un public enthousiaste.</p>
                        </div>
                    </div>
                    <div data-category="concerts" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/547280088_633130153191680_2966147258846042991_n.jpg?stp=dst-jpg_tt6&cstp=mx1040x694&ctp=s1040x694&_nc_cat=104&ccb=1-7&_nc_sid=127cfc&_nc_ohc=Ll3qchMvU-gQ7kNvwGASAkx&_nc_oc=Adp8fXzUqc-P07iIf5TkxFx61x-kUNedpoSUd5eHPvqrlCml8gcT6V2cDx00Anb5DpghvKg6lB7HNJns-4MCeOrm&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=xg_woopOjdTPi7PZgpjYNQ&_nc_ss=7b2a8&oh=00_AQGJO6_K_WIdB1vwenwfaCASfBUJZcVFr241BLPhgXLvkg&oe=6A93EB75" alt="Chorale" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Concerts</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Chœur Pop & Harmonie</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Représentation chorale lors du festival local.</p>
                        </div>
                    </div>
                    <div data-category="concerts" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/545692817_633129973191698_9096609539446147215_n.jpg?stp=dst-jpg_tt6&cstp=mx1040x694&ctp=s1040x694&_nc_cat=105&ccb=1-7&_nc_sid=127cfc&_nc_ohc=L3VjhHpvLQgQ7kNvwHWNUG7&_nc_oc=AdrJdH3p_CqsGcUuk_BzQpiayBu8IRyHv3PfnskC_S3VVmkcYTHKBLXj3MgZjPGexbb5cMFC8zW6UeRO3ZIhEZbH&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=V_YJxCC8Y2GbQHfj1wZgTg&_nc_ss=7b2a8&oh=00_AQHqdmhoKJ79-JwIl1t_8DTlO0hek_e8d853jaV4U02Z6w&oe=6A93CFFF" alt="Solo" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Concerts</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Solistes en Scène</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Mise en lumière des talents individuels de l'école.</p>
                        </div>
                    </div>

                    <!-- REPETITIONS (4 cartes) -->
                    <div data-category="repetitions" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/527741266_602493649588664_4869049062998773250_n.jpg?stp=dst-jpg_tt6&cstp=mx1367x2048&ctp=s1367x2048&_nc_cat=102&ccb=1-7&_nc_sid=127cfc&_nc_ohc=s5CmsWkQZBoQ7kNvwEwfXGM&_nc_oc=Adr2d_EH8XnxWo9rEpF49R_rQ-ezsfcyki-okzkYClTa199Nfvxl-oX24UVPVbxsKzdjLYzj6jHheS3TcYSHL_bg&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=M5MKdnMqHBAFXfFLKM7Kmw&_nc_ss=7b2a8&oh=00_AQE9m5P4XVCEy9z13SxCZIEhMOpUFlb_JTGfLzlnhUpCUA&oe=6A93C238" alt="Répétition Pop/Rock" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Répétitions</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Atelier Pop/Rock</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Ajustement des morceaux avant le grand spectacle.</p>
                        </div>
                    </div>
                    <div data-category="repetitions" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/518248168_589019584269404_6749332262142179572_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1743&ctp=s2048x1743&_nc_cat=111&ccb=1-7&_nc_sid=127cfc&_nc_ohc=E-TvF76at-IQ7kNvwHzLaUB&_nc_oc=AdoGyIcUwNSjkFhrSjT0YNbU-pmNkZAIfwwPdJLHsbm3oQAO94tk88AffLCtxeOKqKcJZR5fwT1hF9qCvc4Mn_X1&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=7lFaGuOGcSJy_GbfsXr9Mg&_nc_ss=7b2a8&oh=00_AQHH53INGvsJeyRg6x4yVrTLri3wKQQUqT3-9BafYsIBSw&oe=6A93CC23" alt="Cuivres" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Répétitions</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Section Vents & Flûtes</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Harmonisation des pupitres en répétition générale.</p>
                        </div>
                    </div>
                    <div data-category="repetitions" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/518328081_589019717602724_6900879711655229072_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1637&ctp=s2048x1637&_nc_cat=106&ccb=1-7&_nc_sid=127cfc&_nc_ohc=jRDlNBEdYdAQ7kNvwGzJFIM&_nc_oc=Adpuigjo1qnVJ2JMLKCBicgsGB5b78mAe-N95y3KEu5QtPnsKZjksZAEQq9jK6XArfZVEe-j3KsbdZMKkFdkQRBO&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=p_bMUuJ2_XV4knznh_5K1g&_nc_ss=7b2a8&oh=00_AQGJzytB76WR-XCXx00d4AXMj7oa8W_d3-cJ9kX2fJAF5Q&oe=6A93EF5B" alt="Duo piano" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Répétitions</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Duo Quatre Mains</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Synchronisation et écoute mutuelle sur piano à queue.</p>
                        </div>
                    </div>
                    <div data-category="repetitions" class="filtered-item relative group rounded-3xl overflow-hidden h-72 shadow-sm hover:shadow-md transition duration-300">
                        <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-6/518372170_589585550879474_4805534713143618386_n.jpg?stp=dst-jpg_tt6&cstp=mx2048x1368&ctp=s2048x1368&_nc_cat=101&ccb=1-7&_nc_sid=127cfc&_nc_ohc=fPi-KCJrQHoQ7kNvwHZHJ5y&_nc_oc=AdqW5TXj4jFutKmLEJAVdCABmF5oF1RAY0VEplfnfT0K7hZTca_3JVkI1RnacOYBxIfpf1IbJCLBQ8oSi3ppL75b&_nc_zt=23&_nc_ht=scontent.fabj3-2.fna&_nc_gid=_Peku0_TNk22NbuXb5fo_Q&_nc_ss=7b2a8&oh=00_AQEOa_k0f9gpCb6ApiE77Z4ZA3Qz7H4nHJGoNZcLIzg9mA&oe=6A93D2D9" alt="Rythmique" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-slate-950/80 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-full">Répétitions</span>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h3 class="text-lg font-semibold">Section Rythmique</h3>
                            <p class="text-slate-300 text-xs line-clamp-2 mt-0.5">Mise en place du groove basse-batterie.</p>
                        </div>
                    </div>
                </div>

                <!-- Lecteur Vidéo Intégré -->
                <div class="w-full max-w-full mx-auto mt-10">
                    <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 shadow-2xl shadow-slate-950/20 max-h-[800px]">
                        <!-- Format réduit (21/9 sur PC et 16/9 sur mobile) -->
                        <div class="relative w-full aspect-video sm:aspect-[21/9] max-h-[800px] bg-black">
                            <video 
                                id="vam-video" 
                                controls 
                                preload="metadata" 
                                poster="asset/img/vam.mp4" 
                                class="w-full h-full object-cover">
                                <source src="asset/img/vam.mp4" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture de vidéos HTML5.
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Section Contact -->
        <section id="contact" class="bg-slate-50 py-12 sm:py-16 lg:py-20 px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-7xl mx-auto">
                
                <!-- En-tête de section -->
                <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold tracking-wide uppercase mb-4">
                        <i class="fa-solid fa-comment-dots text-amber-600"></i>
                        <span>Contact & Inscription</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                        Contactez nous ou <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">inscrivez votre enfant</span>
                    </h2>

                    <p class="text-slate-600 mt-4 text-sm sm:text-base lg:text-lg">
                        Une question sur nos cours ou envie d'une séance d'essai offerte ? Notre équipe pédagogique vous répond sous 24h ouvrées.
                    </p>
                </div>

                <!-- Conteneur principal (Grille Responsive) -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                    
                    <!-- Carte Gauche : Coordonnées (5 colonnes sur lg) -->
                    <div class="lg:col-span-5 bg-slate-900 text-white p-6 sm:p-8 lg:p-10 rounded-3xl shadow-xl flex flex-col justify-between">
                        <div>
                            <span class="text-amber-400 font-semibold text-xs uppercase tracking-wider block mb-2">
                                Nous joindre directement
                            </span>
                            <h3 class="text-xl sm:text-2xl font-semibold mb-3">Coordonnées de l'école</h3>
                            <p class="text-slate-400 text-sm mb-8">
                                Notre secrétariat pédagogique vous accueille du lundi au samedi.
                            </p>

                            <div class="space-y-6">
                                <!-- Adresse -->
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-400 flex-shrink-0">
                                        <i class="fa-solid fa-location-dot"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-white text-base">Angré Star 9 Église VPR</h4>
                                        <p class="text-slate-400 text-xs mt-0.5">Non loin de l'école Victor Loba</p>
                                    </div>
                                </div>

                                <!-- Téléphone -->
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-400 flex-shrink-0">
                                        <i class="fa-solid fa-phone"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-white text-base">01 42 68 90 20</h4>
                                        <p class="text-slate-400 text-xs mt-0.5">Contact du secrétariat</p>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-400 flex-shrink-0 break-all">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h4 class="font-semibold text-white text-base break-all">VacanceMusique@gmail.com</h4>
                                        <p class="text-slate-400 text-xs mt-0.5">Réponse sous 24h</p>
                                    </div>
                                </div>

                                <!-- Horaires -->
                                <div class="flex items-start gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-amber-400 flex-shrink-0">
                                        <i class="fa-regular fa-clock"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-white text-base">Horaires d'ouverture</h4>
                                        <p class="text-slate-400 text-xs mt-0.5">Lun - Sam : 09h00 - 19h30</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-slate-800 flex items-center gap-2 text-xs text-slate-400">
                            <i class="fa-solid fa-shield-halved text-amber-400"></i>
                            <span>Inscriptions ouvertes toute l'année</span>
                        </div>
                    </div>

                    <!-- Formulaire de contact (7 colonnes sur lg) -->
                    <div class="lg:col-span-7 w-full bg-white p-6 sm:p-8 lg:p-10 rounded-3xl shadow-sm border border-slate-200">
                        <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mb-2">Contactez-nous</h3>
                        <p class="text-slate-500 text-sm mb-6">Remplissez ce formulaire et notre équipe vous répondra dans les plus brefs délais.</p>

                        <form id="contact-form" action="process_form.php" method="POST" class="space-y-4">
                                    <!-- Jeton CSRF -->
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    
                                    <!-- Zone d'affichage des notifications (en haut) -->
                                    <div id="form-response" class="hidden p-4 rounded-xl text-sm font-medium transition-all mb-4"></div>

                                    <!-- Champs Prénom & Nom -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label for="firstname" class="block text-sm font-semibold text-slate-700 mb-1.5">Prénom *</label>
                                            <input type="text" id="firstname" name="firstname" placeholder="John" required
                                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                                        </div>
                                        <div>
                                            <label for="lastname" class="block text-sm font-semibold text-slate-700 mb-1.5">Nom *</label>
                                            <input type="text" id="lastname" name="lastname" placeholder="Doe" required
                                                class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div>
                                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Adresse email *</label>
                                        <input type="email" id="email" name="email" placeholder="john.doe@example.com" required
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                                    </div>

                                    <!-- Sujet -->
                                    <div>
                                        <label for="subject" class="block text-sm font-semibold text-slate-700 mb-1.5">Sujet</label>
                                        <input type="text" id="subject" name="subject" placeholder="Demande d'information"
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition">
                                    </div>

                                    <!-- Message -->
                                    <div>
                                        <label for="message" class="block text-sm font-semibold text-slate-700 mb-1.5">Message *</label>
                                        <textarea id="message" name="message" rows="4" placeholder="Votre message..." required
                                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:bg-white transition resize-none"></textarea>
                                    </div>

                                    <!-- Bouton d'envoi -->
                                    <button type="submit" id="btn-submit"
                                        class="w-full py-3.5 px-6 rounded-xl bg-slate-700 hover:bg-slate-800 active:scale-[0.99] text-white font-semibold text-sm tracking-wide transition shadow-md">
                                        Envoyer le message
                                    </button>
                        </form>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Pied de page -->
    <footer class="bg-slate-950 text-slate-500 py-8 border-t border-slate-800 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
            <p>&copy; <?php echo date('Y'); ?> Vacance Musique (VAM). Tous droits réservés.</p>
            <p class="text-xs text-slate-600">
                Conçu & développé par 
                <button id="open-author-modal" class="text-slate-400 hover:text-brand-secondary underline underline-offset-4 transition font-medium focus:outline-none">
                    Pacome Kouadio / Développeur
                </button>
            </p>
        </div>
    </footer>

    <!-- Modale Auteur -->
    <div id="author-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl relative transform transition-all scale-95 opacity-0 duration-200" id="author-modal-content">
            <button id="close-author-modal" class="absolute top-4 right-4 text-slate-400 hover:text-white focus:outline-none p-1" aria-label="Fermer la modale">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="relative w-24 h-24 mx-auto mb-4">
                <img src="https://scontent.fabj3-2.fna.fbcdn.net/v/t39.30808-1/452319236_341028285728906_5053733495297847375_n.jpg?stp=cp6_dst-jpg_tt6&cstp=mx806x806&ctp=s200x200&_nc_cat=108&ccb=1-7&_nc_sid=e99d92&_nc_eui2=AeFJVOsQXlMrqCeEAgqv1ZswN84h6KfgzeQ3ziHop-DN5CJuTz3YeiJmqABQ8GAxH75CNSThQ1P3Cwr0qnOoNcLJ&_nc_ohc=0U2amVhVHSQQ7kNvwF_5MJV&_nc_oc=Adra0Yi2T9gy-9525dTSTNv709D-S8XnX9nEY0AfJiY2x6lDNduHG4q9dsVin-jGnkZGVBSR-kELoa_ReSAw4FPn&_nc_zt=24&_nc_ht=scontent.fabj3-2.fna&_nc_gid=rO9Lzg5-eWOvfILTGz3K9A&_nc_ss=7b2a8&oh=00_AQGNYsNeKq5xYDq6-ryYky7bdUgTrbP34DuYxFTiY_plOA&oe=6A921DA4" alt="Photo de Pacome Kouadio" class="w-24 h-24 rounded-full object-cover border-2 border-brand-secondary shadow-lg">
            </div>

            <h3 class="text-xl font-bold text-white">Pacome Kouadio</h3>
            <p class="text-xs text-brand-secondary font-medium uppercase tracking-wider mb-3">Développeur Web</p>
            
            <p class="text-sm text-slate-300 leading-relaxed mb-6">
                Développeur web passionné, spécialisé dans la création de sites web modernes, dynamiques et performants.
            </p>

            <a href="https://pacome-kouadio.gt.tc" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-2 w-full bg-brand-secondary hover:bg-amber-600 text-slate-900 font-bold py-3 px-5 rounded-xl transition">
                <span>Voir mon portfolio</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- WhatsApp Flottant -->
    <div class="fixed bottom-6 right-6 z-50 animate-bounce">
        <a href="https://api.whatsapp.com/send?phone=2250000000000&text=Bonjour,%20je%20souhaite%20obtenir%20des%20informations%20sur%20Vacance%20Musique." 
        target="_blank" 
        rel="noopener noreferrer"
        class="relative flex items-center justify-center group"
        aria-label="Contactez-nous sur WhatsApp">
            
            <span class="absolute -inset-1 rounded-full bg-emerald-500 opacity-40 group-hover:opacity-100 animate-ping transition duration-300"></span>

            <div class="relative bg-emerald-500 text-white rounded-full p-4 shadow-2xl flex items-center justify-center transition-all duration-300 transform group-hover:scale-110 group-hover:rotate-12 group-hover:bg-emerald-600">
                <svg class="w-8 h-8 fill-current" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-1.157 4.228 4.303-1.131zm10.743-6.533c-.287-.143-1.697-.837-1.96-.933-.262-.096-.453-.143-.644.143-.19.287-.739.933-.906 1.124-.167.19-.334.215-.621.072-1.749-.877-2.903-1.565-4.06-3.551-.307-.527.308-.489.88-1.635.096-.19.048-.358-.024-.501-.072-.143-.644-1.552-.883-2.124-.233-.558-.47-.482-.644-.491l-.549-.01c-.19 0-.501.072-.763.358s-1.003.98-1.003 2.39 1.027 2.772 1.17 2.964c.143.19 2.022 3.088 4.899 4.329.684.296 1.218.473 1.634.605.687.219 1.313.188 1.808.115.552-.082 1.697-.693 1.936-1.362.239-.669.239-1.242.167-1.362-.072-.12-.263-.192-.55-.335z"/>
                </svg>
            </div>
        </a>
    </div>

    <!-- 2. JS de Bootstrap (avec Popper inclus pour les modales, dropdowns, tooltips) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>