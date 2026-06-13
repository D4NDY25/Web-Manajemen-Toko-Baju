  </div><!-- end content-area -->
</div><!-- end main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
setTimeout(() => {
  document.querySelectorAll('.alert').forEach(el => {
    el.classList.remove('show');
    setTimeout(() => el.remove(), 300);
  });
}, 3000);
</script>
</body>
</html>
