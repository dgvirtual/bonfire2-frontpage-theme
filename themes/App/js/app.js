/** contributors data - maybe move to the card itself? */
function contributorsData() {
    return {
        contributors: [],
        loading: true,
        init() {
            fetch('https://api.github.com/repos/lonnieezell/Bonfire2/contributors')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    this.contributors = data.filter(contributor => contributor.login !== 'dependabot[bot]').slice(0, 5);
                })
                .catch(error => {
                    console.error('Error fetching contributors:', error);
                })
                .finally(() => {
                    this.loading = false;
                });
        }
    }
};

// Highlight the active in-page anchor link based on the section in view.
// Only hash links are handled here; real navigation links must navigate.
document.addEventListener('DOMContentLoaded', function() {
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    const sections = document.querySelectorAll('.card[id]'); // Only select sections with an id

    const observerOptions = {
        root: null,
        rootMargin: '0px 0px -50% 0px', // Adjust the bottom margin to trigger earlier
        threshold: 0.1 // Lower threshold to detect smaller sections
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navLinks.forEach(link => link.classList.remove('active'));
                const activeLink = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    }, observerOptions);

    sections.forEach(section => {
        observer.observe(section);
    });

    navLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            const targetId = this.getAttribute('href').slice(1);
            const targetElement = targetId ? document.getElementById(targetId) : null;

            if (!targetElement) {
                return;
            }

            event.preventDefault();
            const offsetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - 70; // Adjust this value based on your navbar height

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });

            navLinks.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Highlight the correct nav item on page load based on the URL hash
    const currentHash = window.location.hash;
    if (currentHash) {
        const activeLink = document.querySelector(`.nav-link[href="${currentHash}"]`);
        if (activeLink) {
            navLinks.forEach(nav => nav.classList.remove('active'));
            activeLink.classList.add('active');
        }
    }
});