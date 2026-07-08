<footer class="footer">
  <div class="container footer__grid">
    <div>
      <h3><?= \App\Core\Lang::t('common.site_name') ?></h3>
      <p><?= $locale === 'ar' ? 'أفضل تجربة طعام في بني سويف' : 'The best dining experience in Beni Suef' ?></p>
    </div>
    <div class="footer__social">
      <a href="#" aria-label="WhatsApp">WhatsApp</a>
      <a href="#" aria-label="Facebook">Facebook</a>
      <a href="#" aria-label="Instagram">Instagram</a>
    </div>
  </div>
  <p class="footer__copy">&copy; <?= date('Y') ?> <?= \App\Core\Lang::t('common.site_name') ?></p>
</footer>
<a href="https://wa.me/201093027040" class="floating-whatsapp" aria-label="WhatsApp">💬</a>
<button class="back-to-top" id="backToTop" aria-label="Back to top">↑</button>
