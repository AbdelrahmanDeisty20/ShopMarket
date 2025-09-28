<footer class="site-footer" style="background:#f8f9fa; padding:10px 0; font-size:13px; color:#555;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
            <div>© <span id="year"></span> MegaShop</div>
            <div style="color:#777;">All rights reserved</div>
        </div>
    </div>
</footer>

<script>
    // تحديث السنة تلقائيًا
    document.getElementById('year').innerText = new Date().getFullYear();
</script>

@include('web.layouts.script')
</body>
</html>
