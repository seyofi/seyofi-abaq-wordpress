</main>
<footer class="foot">
  <div class="wrap">
    <div>
      <div class="logo"><?php bloginfo( 'name' ); ?> <small>ABAQ</small></div>
      <p class="concept"><?php echo esc_html( abaq_text( 'notice' ) ); ?> قالب WordPress صممه <span class="brand-sey">SEYOFI</span> لعرض الأسلوب: العطور والأسعار افتراضية، ولا يُجمع أي بيان ولا يُنفَّذ أي دفع.</p>
    </div>
    <div>
      <p>تريدين متجرًا مثله لنشاطكِ؟</p>
      <p><a href="https://wa.me/966508500819?text=%D8%A3%D8%B1%D9%8A%D8%AF%20%D9%85%D8%AA%D8%AC%D8%B1%D9%8B%D8%A7%20%D9%85%D8%AB%D9%84%20%D9%86%D9%85%D9%88%D8%B0%D8%AC%20%D8%B9%D8%A8%D9%82" rel="noopener">راسلينا على واتساب</a> · <a href="https://seyofi.github.io/seyofi-intelligent-core/" rel="noopener">موقع SEYOFI</a></p>
    </div>
  </div>
</footer>

<dialog class="note quick" id="quick" aria-labelledby="q-name"></dialog>
<dialog class="drawer" id="bag" aria-labelledby="bag-title">
  <div class="drawer-in">
    <div class="drawer-head"><h2 id="bag-title">حقيبتكِ</h2><button type="button" class="x" id="close-bag" aria-label="إغلاق">×</button></div>
    <ul class="lines" id="lines"></ul>
    <div class="ship" id="ship"></div>
    <div class="total"><span>المجموع</span><strong id="total">0 ر.س</strong></div>
    <button class="btn" type="button" id="checkout">إتمام الطلب</button>
  </div>
</dialog>
<?php wp_footer(); ?>
</body>
</html>
