document.documentElement.classList.remove('no-js');

document.addEventListener('DOMContentLoaded', function () {
    // Navbar: sombra/compactação ao rolar
    const navbar = document.getElementById('main-nav');
    const onScroll = () => navbar.classList.toggle('scrolled', window.scrollY > 30);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menu mobile: fecha ao clicar em um link
    const collapseEl = document.getElementById('navbarNav');
    collapseEl.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            if (collapseEl.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
            }
        });
    });

    // Rótulo do botão do menu acompanha o estado (leitores de tela)
    const toggler = document.querySelector('.navbar-toggler');
    if (toggler) {
        collapseEl.addEventListener('shown.bs.collapse', () => toggler.setAttribute('aria-label', 'Fechar menu'));
        collapseEl.addEventListener('hidden.bs.collapse', () => toggler.setAttribute('aria-label', 'Abrir menu'));
    }

    // Revelação de elementos ao rolar
    const reveals = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(el => io.observe(el));
    } else {
        reveals.forEach(el => el.classList.add('is-visible'));
    }

    // Formulário: validação do Bootstrap + estado de envio
    document.querySelectorAll('form.needs-validation').forEach(form => {
        const fields = form.querySelectorAll('.form-control');
        const submitBtn = form.querySelector('button[type="submit"]');

        // Liga cada campo à sua mensagem de erro e marca aria-invalid
        fields.forEach(field => {
            const feedback = field.parentElement.querySelector('.invalid-feedback');
            if (feedback) {
                feedback.id = feedback.id || field.id + '-erro';
                field.setAttribute('aria-describedby', feedback.id);
            }
            field.addEventListener('input', () => {
                if (form.classList.contains('was-validated')) {
                    field.setAttribute('aria-invalid', String(!field.checkValidity()));
                }
            });
        });

        const setLoading = (loading) => {
            if (!submitBtn) return;
            submitBtn.disabled = loading;
            submitBtn.setAttribute('aria-busy', String(loading));
            submitBtn.querySelector('.btn-label')?.classList.toggle('d-none', loading);
            submitBtn.querySelector('.btn-loading')?.classList.toggle('d-none', !loading);
        };

        form.addEventListener('submit', (event) => {
            fields.forEach(field => field.setAttribute('aria-invalid', String(!field.checkValidity())));
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }
            setLoading(true);
        });

        // Voltar pelo navegador (cache bfcache) não deixa o botão travado em "Enviando..."
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) setLoading(false);
        });
    });
});
