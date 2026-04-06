<footer id="contact" role="contentinfo" style="background-color: hsl(var(--foreground)); color: hsl(var(--background));">

  <!-- Back to top -->
  <div class="container-bank">
    <div class="flex justify-end py-3 border-b" style="border-color: rgba(255,255,255,0.1);">
      <a href="#home" class="flex items-center gap-1.5 text-sm tap-target transition-colors"
         style="color: rgba(255,255,255,0.6);"
         onmouseover="this.style.color='rgba(255,255,255,1)'"
         onmouseout="this.style.color='rgba(255,255,255,0.6)'">
        <i data-lucide="arrow-up" class="w-4 h-4" aria-hidden="true"></i> Back to top
      </a>
    </div>
  </div>

  <div class="container-bank py-10 md:py-14">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8">

      <!-- Contact column -->
      <div class="col-span-2 md:col-span-3 lg:col-span-1">
        <img src="<?= base_url('assets/images/bank-logo.png') ?>"
             alt="JPC Bank"
             class="h-10 w-auto mb-4"
             style="filter: brightness(0) invert(1);" />

        <div class="space-y-2.5 text-sm" style="color: rgba(255,255,255,0.7);">
          <a href="tel:02572220055" class="flex items-center gap-2 tap-target transition-colors"
             onmouseover="this.style.color='rgba(255,255,255,1)'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">
            <i data-lucide="phone" class="w-4 h-4 flex-shrink-0" aria-hidden="true"></i>0257-2220055
          </a>
          <a href="mailto:info@jpcb.in" class="flex items-center gap-2 tap-target transition-colors"
             onmouseover="this.style.color='rgba(255,255,255,1)'" onmouseout="this.style.color='rgba(255,255,255,0.7)'">
            <i data-lucide="mail" class="w-4 h-4 flex-shrink-0" aria-hidden="true"></i>info@jpcb.in
          </a>
          <p class="flex items-start gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 flex-shrink-0 mt-0.5" aria-hidden="true"></i>
            <span>Near Railway Station,<br>Jalgaon – 425001, Maharashtra</span>
          </p>
        </div>

        <!-- Social Icons -->
        <div class="flex items-center gap-2 mt-4">
          <a href="#facebook" class="w-9 h-9 rounded-full flex items-center justify-center tap-target transition-colors"
             style="background-color: rgba(255,255,255,0.1);"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.1)'"
             aria-label="Facebook">
            <i data-lucide="facebook" class="w-4 h-4"></i>
          </a>
          <a href="#twitter" class="w-9 h-9 rounded-full flex items-center justify-center tap-target transition-colors"
             style="background-color: rgba(255,255,255,0.1);"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.1)'"
             aria-label="Twitter">
            <i data-lucide="twitter" class="w-4 h-4"></i>
          </a>
          <a href="#linkedin" class="w-9 h-9 rounded-full flex items-center justify-center tap-target transition-colors"
             style="background-color: rgba(255,255,255,0.1);"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.1)'"
             aria-label="LinkedIn">
            <i data-lucide="linkedin" class="w-4 h-4"></i>
          </a>
          <a href="#youtube" class="w-9 h-9 rounded-full flex items-center justify-center tap-target transition-colors"
             style="background-color: rgba(255,255,255,0.1);"
             onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='rgba(255,255,255,0.1)'"
             aria-label="YouTube">
            <i data-lucide="youtube" class="w-4 h-4"></i>
          </a>
        </div>
      </div>

      <!-- About links -->
      <div>
        <h3 class="font-semibold mb-3 capitalize text-sm" style="color: rgba(255,255,255,1);">About</h3>
        <ul class="space-y-1.5">
          <li><a href="#about"      class="footer-link">About Us</a></li>
          <li><a href="#board"      class="footer-link">Board of Directors</a></li>
          <li><a href="#management" class="footer-link">Management Team</a></li>
          <li><a href="#awards"     class="footer-link">Awards</a></li>
          <li><a href="#gallery"    class="footer-link">Gallery</a></li>
        </ul>
      </div>

      <!-- Products links -->
      <div>
        <h3 class="font-semibold mb-3 capitalize text-sm" style="color: rgba(255,255,255,1);">Products</h3>
        <ul class="space-y-1.5">
          <li><a href="#savings"  class="footer-link">Savings Account</a></li>
          <li><a href="#fd"       class="footer-link">Fixed Deposit</a></li>
          <li><a href="#loans"    class="footer-link">Loans</a></li>
          <li><a href="#msme"     class="footer-link">MSME Banking</a></li>
          <li><a href="#agri"     class="footer-link">Agri Finance</a></li>
          <li><a href="#rates"    class="footer-link">Interest Rates</a></li>
        </ul>
      </div>

      <!-- Services links -->
      <div>
        <h3 class="font-semibold mb-3 capitalize text-sm" style="color: rgba(255,255,255,1);">Services</h3>
        <ul class="space-y-1.5">
          <li><a href="#mobile-banking"  class="footer-link">Mobile Banking</a></li>
          <li><a href="#rtgs-neft"       class="footer-link">UPI / RTGS / NEFT</a></li>
          <li><a href="#branch-locator"  class="footer-link">ATM Locator</a></li>
          <li><a href="#lockers"         class="footer-link">Lockers</a></li>
          <li><a href="#charges"         class="footer-link">Service Charges</a></li>
          <li><a href="#emi-calculator"  class="footer-link">EMI Calculator</a></li>
        </ul>
      </div>

      <!-- Help links -->
      <div>
        <h3 class="font-semibold mb-3 capitalize text-sm" style="color: rgba(255,255,255,1);">Help</h3>
        <ul class="space-y-1.5">
          <li><a href="#contact"       class="footer-link">Customer Support</a></li>
          <li><a href="#faq"           class="footer-link">FAQs</a></li>
          <li><a href="#complaints"    class="footer-link">Lodge Complaint</a></li>
          <li><a href="#escalation"    class="footer-link">Escalation Matrix</a></li>
          <li><a href="#downloads"     class="footer-link">Downloads</a></li>
          <li><a href="#rbi-awareness" class="footer-link">RBI Awareness</a></li>
        </ul>
      </div>

      <!-- Policies links -->
      <div>
        <h3 class="font-semibold mb-3 capitalize text-sm" style="color: rgba(255,255,255,1);">Policies</h3>
        <ul class="space-y-1.5">
          <li><a href="#privacy"       class="footer-link">Privacy Policy</a></li>
          <li><a href="#terms"         class="footer-link">Terms &amp; Conditions</a></li>
          <li><a href="#disclaimer"    class="footer-link">Disclaimer</a></li>
          <li><a href="#accessibility" class="footer-link">Accessibility Statement</a></li>
          <li><a href="#sitemap"       class="footer-link">Sitemap</a></li>
          <li><a href="#fpc"           class="footer-link">Fair Practice Code</a></li>
        </ul>
      </div>

    </div>
  </div>

  <!-- Bottom bar -->
  <div class="border-t" style="border-color: rgba(255,255,255,0.1);">
    <div class="container-bank py-4">
      <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-xs" style="color: rgba(255,255,255,0.5);">
        <p>© <?= date('Y') ?> The Jalgaon Peoples Co-Op. Bank Ltd. All rights reserved.</p>
        <div class="flex items-center gap-3">
          <a href="#rbi" class="transition-colors flex items-center gap-1"
             onmouseover="this.style.color='rgba(255,255,255,1)'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">
            RBI Guidelines <i data-lucide="external-link" class="w-3 h-3" aria-hidden="true"></i>
          </a>
          <span>|</span>
          <span>Multi-State Scheduled Co-operative Bank</span>
        </div>
      </div>
    </div>
  </div>

</footer>
