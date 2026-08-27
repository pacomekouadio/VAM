document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Gestion du Menu Mobile
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('icon-open');
    const iconClose = document.getElementById('icon-close');
    const mobileLinks = mobileMenu ? mobileMenu.querySelectorAll('a') : [];

    function toggleMenu() {
        if (!mobileMenu || !iconOpen || !iconClose) return;
        mobileMenu.classList.toggle('hidden');
        iconOpen.classList.toggle('hidden');
        iconClose.classList.toggle('hidden');
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', toggleMenu);
    }

    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                toggleMenu();
            }
        });
    });

    // 2. Gestion de la modale Auteur
    const openModalBtn = document.getElementById('open-author-modal');
    const closeModalBtn = document.getElementById('close-author-modal');
    const authorModal = document.getElementById('author-modal');
    const modalContent = document.getElementById('author-modal-content');

    function openAuthorModal() {
        if (!authorModal || !modalContent) return;
        authorModal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeAuthorModal() {
        if (!authorModal || !modalContent) return;
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            authorModal.classList.add('hidden');
        }, 200);
    }

    if (openModalBtn) openModalBtn.addEventListener('click', openAuthorModal);
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeAuthorModal);

    if (authorModal) {
        authorModal.addEventListener('click', (e) => {
            if (e.target === authorModal) {
                closeAuthorModal();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !authorModal.classList.contains('hidden')) {
                closeAuthorModal();
            }
        });
    }

    // 3. Animations sur défilement (Intersection Observer)
    const animatedElements = document.querySelectorAll('[data-animate]');

    if (animatedElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fadeInUp');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        animatedElements.forEach((el) => observer.observe(el));
    }

    // 4. Header au défilement
    const header = document.getElementById('main-header');

    if (header) {
        const handleScroll = () => {
            if (window.scrollY > 30) {
                header.classList.remove('bg-transparent');
                header.classList.add('bg-slate-900/95', 'backdrop-blur-md', 'shadow-lg');
            } else {
                header.classList.remove('bg-slate-900/95', 'backdrop-blur-md', 'shadow-lg');
                header.classList.add('bg-transparent');
            }
        };

        window.addEventListener('scroll', handleScroll);
        handleScroll();
    }

    // 5. Compteurs animés
    const counters = document.querySelectorAll('.counter');
    const speed = 700;

    const animateCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        const updateCount = () => {
            const count = +counter.innerText;
            const inc = Math.ceil(target / (speed / 10));

            if (count < target) {
                counter.innerText = Math.min(count + inc, target);
                setTimeout(updateCount, 25);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    };

    const counterObserver = new IntersectionObserver((entries, observerInstance) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observerInstance.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));

    // 6. Filtrage des éléments
    const filterBtns = document.querySelectorAll(".filter-btn");
    const layoutAll = document.getElementById("layout-all");
    const layoutFiltered = document.getElementById("layout-filtered");
    const filteredItems = document.querySelectorAll(".filtered-item");

    filterBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            filterBtns.forEach(b => {
                b.classList.remove("bg-slate-900", "text-white");
                b.classList.add("bg-slate-100", "text-slate-700");
            });
            btn.classList.remove("bg-slate-100", "text-slate-700");
            btn.classList.add("bg-slate-900", "text-white");

            const filterValue = btn.getAttribute("data-filter");

            if (filterValue === "all") {
                if (layoutFiltered) layoutFiltered.classList.add("hidden");
                if (layoutAll) layoutAll.classList.remove("hidden");
            } else {
                if (layoutAll) layoutAll.classList.add("hidden");
                if (layoutFiltered) layoutFiltered.classList.remove("hidden");

                filteredItems.forEach(item => {
                    const itemCategory = item.getAttribute("data-category");
                    item.style.display = (itemCategory === filterValue) ? "block" : "none";
                });
            }
        });
    });

    // 7. Traitement AJAX du Formulaire de Contact
    const contactForm = document.getElementById('contact-form');

    if (contactForm) {
        contactForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = this;
            const submitBtn = document.getElementById('btn-submit');
            const responseBox = document.getElementById('form-response');
            const formData = new FormData(form);

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Envoi en cours...';
            }

            if (responseBox) {
                responseBox.className = 'hidden p-4 rounded-xl text-sm font-medium transition-all mb-4';
                responseBox.innerHTML = '';
            }

            try {
                const res = await fetch('process_form.php', {
                    method: 'POST',
                    body: formData
                });

                if (!res.ok) {
                    throw new Error(`Erreur HTTP: ${res.status}`);
                }

                const data = await res.json();

                if (responseBox) {
                    responseBox.classList.remove('hidden');

                    if (data.success) {
                        responseBox.classList.add('bg-emerald-50', 'text-emerald-800', 'border', 'border-emerald-200');
                        responseBox.innerHTML = `
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>${data.message}</span>
                            </div>`;
                        form.reset();
                    } else {
                        responseBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');

                        if (data.errors && data.errors.length > 0) {
                            let htmlList = '<p class="font-bold mb-1">Veuillez corriger les erreurs suivantes :</p><ul class="list-disc list-inside space-y-1">';
                            data.errors.forEach(err => {
                                htmlList += `<li>${err}</li>`;
                            });
                            htmlList += '</ul>';
                            responseBox.innerHTML = htmlList;
                        } else if (data.message) {
                            responseBox.innerHTML = data.message;
                        }
                    }

                    // Défilement automatique vers la boîte de message en haut
                    responseBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } catch (err) {
                console.error('Détail de l\'erreur AJAX :', err);
                if (responseBox) {
                    responseBox.classList.remove('hidden');
                    responseBox.classList.add('bg-rose-50', 'text-rose-800', 'border', 'border-rose-200');
                    responseBox.innerHTML = 'Une erreur réseau est survenue. Impossible de joindre le serveur.';
                    responseBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Envoyer le message';
                }
            }
        });
    }
});