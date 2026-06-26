    </div><!-- /page-content -->
  </main>
</div><!-- /app-layout -->

<script>
/* Toggle sidebar mobile */
const toggle  = document.getElementById('sidebarToggle');
const overlay = document.getElementById('sidebarOverlay');
const sidebar = document.getElementById('sidebar');
if (toggle) {
  toggle.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
  });
  overlay.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('open');
  });
}
</script>
</body>
</html>
