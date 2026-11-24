<footer class="site-footer">
  <div class="footer-grid">
    <div>
      <div class="brand footer-brand"><span class="brand-mark material-symbols-outlined">spa</span><span><?= htmlspecialchars($siteName) ?></span></div>
      <p>A serene tropical sanctuary where architectural warmth meets lush coastal nature.</p>
    </div>
    <div>
      <h3>Explore</h3>
      <div class="footer-links">
        <a href="?page=home">Home</a><a href="?page=about">About Us</a><a href="?page=rooms">Rooms</a><a href="?page=facilities">Facilities</a>
        <a href="?page=restaurant">Restaurant</a><a href="?page=gallery">Gallery</a><a href="?page=reviews">Reviews</a><a href="?page=contact">Contact</a><a href="?page=account">My Stay</a>
      </div>
    </div>
    <div>
      <h3>Contact</h3>
      <p>142 Coral Palm Cove<br>Tropical Bay, FL 33139</p>
      <p>+1 (305) 555-0194<br>concierge@forestpeakcabana.com</p>
    </div>
    <div>
      <h3>Newsletter</h3>
      <p>Receive seasonal offers and private retreat invitations.</p>
      <form class="newsletter-form" action="api/newsletter.php" method="post">
        <?= csrf_input() ?><input name="email" type="email" maxlength="191" required placeholder="Your email address">
        <button class="button button-light" type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="footer-bottom"><span>© <?= date('Y') ?> <?= htmlspecialchars($siteName) ?>. All rights reserved.</span><span>Privacy Policy · Terms of Service</span></div>
</footer>
