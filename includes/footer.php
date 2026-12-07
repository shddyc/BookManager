        </div>
    </main>
    <div id="footer-wrapper">
        <footer id="footer" class="container">
            <div id="copyright">
                <span>BookManager</span> · Sistema de gestión de librería
                <span class="template-credit">Diseño adaptado de <a href="https://html5up.net/verti" rel="noopener noreferrer" target="_blank">Verti por HTML5 UP</a> (CC BY 3.0).</span>
            </div>
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelector('.nav-toggle')?.addEventListener('click', function () {
    const nav = document.querySelector('#nav');
    const open = nav.classList.toggle('nav-open');
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
    this.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
});
</script>
</body>
</html>