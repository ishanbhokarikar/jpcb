<!-- Utility Bar -->
<div class="border-b py-1.5 text-sm hidden md:block" style="background-color: hsl(var(--muted)); border-color: hsl(var(--border));">
  <div class="container-bank">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-5" style="color: hsl(var(--muted-foreground));">
        <a href="tel:+912572220055" class="flex items-center gap-1.5 hover-primary transition-colors">
          <i data-lucide="phone" class="w-3.5 h-3.5" aria-hidden="true"></i>0257-2220055
        </a>
        <a href="mailto:info@jpcb.in" class="flex items-center gap-1.5 hover-primary transition-colors">
          <i data-lucide="mail" class="w-3.5 h-3.5" aria-hidden="true"></i>info@jpcb.in
        </a>
        <span class="flex items-center gap-1.5">
          <i data-lucide="clock" class="w-3.5 h-3.5" aria-hidden="true"></i>Mon-Sat: 10:00 AM – 4:00 PM
        </span>
      </div>
      <div class="flex items-center gap-3">
        <a href="#branch-locator" class="flex items-center gap-1.5 hover-primary transition-colors font-medium" style="color: hsl(var(--muted-foreground));">
          <i data-lucide="map-pin" class="w-3.5 h-3.5" aria-hidden="true"></i>Locate Branch
        </a>
        <a href="#block-card" class="flex items-center gap-1.5 transition-opacity font-medium" style="color: hsl(var(--destructive));">
          <i data-lucide="credit-card" class="w-3.5 h-3.5" aria-hidden="true"></i>Block ATM Card
        </a>
        <a href="#complaints" class="flex items-center gap-1.5 transition-opacity font-medium" style="color: hsl(var(--destructive));">
          <i data-lucide="alert-triangle" class="w-3.5 h-3.5" aria-hidden="true"></i>Lodge Complaint
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Main Header -->
<header class="shadow-sm sticky top-0 z-50 border-b" role="banner"
  style="background-color: hsl(var(--card)); border-color: hsl(var(--border));">
  <div class="container-bank">
    <div class="flex items-center justify-between py-3 lg:py-0">

      <!-- Logo -->
      <a href="<?= site_url('/') ?>" class="no-highlight flex-shrink-0" aria-label="JPC Bank - Home">
        <img src="<?= base_url('assets/images/bank-logo.png') ?>"
             alt="The Jalgaon Peoples Co-Op. Bank Ltd."
             class="h-10 sm:h-12 lg:h-14 w-auto" />
      </a>

      <!-- Desktop Navigation -->
      <nav id="main-nav" class="hidden lg:flex items-center" role="navigation" aria-label="Main navigation">

        <!-- Home -->
        <a href="<?= site_url('/') ?>" class="flex items-center gap-1 px-4 py-5 font-medium transition-colors tap-target nav-link">Home</a>

        <!-- About (mega menu) -->
        <div class="relative" data-mega-menu="about">
          <a href="#about" class="flex items-center gap-1 px-4 py-5 font-medium transition-colors tap-target nav-link"
             aria-haspopup="true" aria-expanded="false">
            About <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-50" aria-hidden="true"></i>
          </a>
          <div data-dropdown="about" class="hidden absolute top-full left-1/2 -translate-x-1/2 rounded-lg shadow-xl border animate-fade-in z-50"
               style="background-color: hsl(var(--card)); border-color: hsl(var(--border)); min-width: 320px;">
            <div class="p-5">
              <div class="grid grid-cols-1 gap-1">
                <a href="#about"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">About the Bank</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Our story, mission &amp; values</span></a>
                <a href="#board"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Board of Directors</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Leadership &amp; governance</span></a>
                <a href="#management" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Management</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Executive team</span></a>
                <a href="#awards"     class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Awards &amp; Recognition</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Achievements &amp; milestones</span></a>
                <a href="#gallery"    class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Gallery</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Events &amp; activities</span></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Banking (mega menu) -->
        <div class="relative" data-mega-menu="banking">
          <a href="#products" class="flex items-center gap-1 px-4 py-5 font-medium transition-colors tap-target nav-link"
             aria-haspopup="true" aria-expanded="false">
            Banking <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-50" aria-hidden="true"></i>
          </a>
          <div data-dropdown="banking" class="hidden absolute top-full left-1/2 -translate-x-1/2 rounded-lg shadow-xl border animate-fade-in z-50"
               style="background-color: hsl(var(--card)); border-color: hsl(var(--border)); min-width: 500px;">
            <div class="p-5">
              <div class="mb-4">
                <h3 class="text-xs font-bold uppercase tracking-wider mb-2 px-2" style="color: hsl(var(--muted-foreground));">Deposits</h3>
                <div class="grid grid-cols-2 gap-1">
                  <a href="#savings"       class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Savings Account</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Zero balance &amp; regular options</span></a>
                  <a href="#current"       class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Current Account</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">For businesses &amp; entities</span></a>
                  <a href="#fd"            class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Fixed Deposit</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Attractive interest rates</span></a>
                  <a href="#rd"            class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Recurring Deposit</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Monthly savings plan</span></a>
                  <a href="#deposit-rates" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Deposit Rates</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Current interest rates</span></a>
                </div>
              </div>
              <div>
                <h3 class="text-xs font-bold uppercase tracking-wider mb-2 px-2" style="color: hsl(var(--muted-foreground));">Loans</h3>
                <div class="grid grid-cols-2 gap-1">
                  <a href="#vehicle-loan"  class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Vehicle Loan</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Personal &amp; commercial</span></a>
                  <a href="#gold-loan"     class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Gold Loan</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Quick &amp; secure</span></a>
                  <a href="#business-loan" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Business Loan</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">MSME &amp; working capital</span></a>
                  <a href="#agri"          class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Agri Finance</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Kisan Credit &amp; crop loans</span></a>
                  <a href="#loan-rates"    class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Loan Rates</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Current interest rates</span></a>
                  <a href="#emi-calculator" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">EMI Calculator</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Plan your repayments</span></a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Services (mega menu) -->
        <div class="relative" data-mega-menu="services">
          <a href="#services" class="flex items-center gap-1 px-4 py-5 font-medium transition-colors tap-target nav-link"
             aria-haspopup="true" aria-expanded="false">
            Services <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-50" aria-hidden="true"></i>
          </a>
          <div data-dropdown="services" class="hidden absolute top-full left-1/2 -translate-x-1/2 rounded-lg shadow-xl border animate-fade-in z-50"
               style="background-color: hsl(var(--card)); border-color: hsl(var(--border)); min-width: 480px;">
            <div class="p-5">
              <div class="mb-4">
                <h3 class="text-xs font-bold uppercase tracking-wider mb-2 px-2" style="color: hsl(var(--muted-foreground));">Digital</h3>
                <div class="grid grid-cols-2 gap-1">
                  <a href="#mobile-banking" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Mobile Banking</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Bank on your phone</span></a>
                  <a href="#upi"            class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">UPI Service</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Instant payments</span></a>
                  <a href="#rtgs-neft"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">RTGS / NEFT</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Fund transfers</span></a>
                  <a href="#atm"            class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">ATM Services</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">RuPay debit cards</span></a>
                  <a href="#ifsc"           class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">IFSC / MICR Codes</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Branch codes lookup</span></a>
                </div>
              </div>
              <div>
                <h3 class="text-xs font-bold uppercase tracking-wider mb-2 px-2" style="color: hsl(var(--muted-foreground));">Branch</h3>
                <div class="grid grid-cols-2 gap-1">
                  <a href="#lockers"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Lockers</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Safe deposit facility</span></a>
                  <a href="#insurance"    class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Insurance</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">PMSBY / PMJJBY</span></a>
                  <a href="#charges"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Service Charges</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Fee schedule</span></a>
                  <a href="#positive-pay" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Positive Pay</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Cheque security system</span></a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contact (mega menu) -->
        <div class="relative" data-mega-menu="contact">
          <a href="#contact" class="flex items-center gap-1 px-4 py-5 font-medium transition-colors tap-target nav-link"
             aria-haspopup="true" aria-expanded="false">
            Contact <i data-lucide="chevron-down" class="w-3.5 h-3.5 opacity-50" aria-hidden="true"></i>
          </a>
          <div data-dropdown="contact" class="hidden absolute top-full left-1/2 -translate-x-1/2 rounded-lg shadow-xl border animate-fade-in z-50"
               style="background-color: hsl(var(--card)); border-color: hsl(var(--border)); min-width: 320px;">
            <div class="p-5">
              <div class="grid grid-cols-1 gap-1">
                <a href="#contact"        class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Contact Us</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Reach our team</span></a>
                <a href="#branch-locator" class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Branch / ATM Locator</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Find nearby locations</span></a>
                <a href="#complaints"     class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Lodge Complaint</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Submit a grievance</span></a>
                <a href="#escalation"     class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Escalation Matrix</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Complaint escalation path</span></a>
                <a href="#faq"            class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">FAQs</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Common questions answered</span></a>
                <a href="#downloads"      class="flex flex-col px-3 py-2.5 rounded-md transition-colors tap-target dropdown-item"><span class="font-medium text-sm">Downloads</span><span class="text-xs" style="color: hsl(var(--muted-foreground));">Forms, policies &amp; reports</span></a>
              </div>
            </div>
          </div>
        </div>
      </nav>

      <!-- Right Actions -->
      <div class="flex items-center gap-2">
        <button id="search-btn" class="tap-target p-2 rounded-md transition-colors hover-bg-muted" aria-label="Search">
          <i data-lucide="search" class="w-5 h-5"></i>
        </button>

        <a href="#mobile-banking" class="hidden sm:flex btn-accent rounded-md text-sm py-2 px-4 items-center gap-1.5 no-highlight">
          <i data-lucide="smartphone" class="w-4 h-4" aria-hidden="true"></i>
          Digital Banking
        </a>

        <button id="mobile-menu-btn" class="lg:hidden tap-target p-2 rounded-md transition-colors hover-bg-muted"
                aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
          <i id="mobile-menu-icon" data-lucide="menu" class="w-6 h-6"></i>
        </button>
      </div>
    </div>

    <!-- Search Bar (hidden by default) -->
    <div id="search-bar" class="hidden pb-4 animate-fade-in">
      <form action="<?= site_url('search') ?>" method="get" role="search" class="relative">
        <label for="global-search" class="sr-only">Search the website</label>
        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 pointer-events-none" style="color: hsl(var(--muted-foreground));" aria-hidden="true"></i>
        <input id="global-search" type="search" name="q"
               placeholder="Search products, forms, rates, branches, FAQs..."
               maxlength="200"
               class="w-full pl-12 pr-4 py-3 rounded-lg border text-base focus:outline-none focus:ring-2"
               style="background-color: hsl(var(--background)); border-color: hsl(var(--border)); color: hsl(var(--foreground));"
               autocomplete="off">
      </form>
    </div>
  </div>

  <!-- Mobile Menu (hidden by default) -->
  <nav id="mobile-menu" class="hidden lg:hidden border-t animate-fade-in max-h-[70vh] overflow-y-auto"
       style="background-color: hsl(var(--card)); border-color: hsl(var(--border));"
       aria-label="Mobile navigation">
    <div class="container-bank py-3">

      <!-- Emergency actions -->
      <div class="flex flex-wrap gap-2 mb-3 pb-3 border-b" style="border-color: hsl(var(--border));">
        <a href="#branch-locator" class="flex items-center gap-1.5 text-sm font-medium px-3 py-2 rounded-md"
           style="color: hsl(var(--muted-foreground)); background-color: hsl(var(--muted));">
          <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i>Locate Branch
        </a>
        <a href="#block-card" class="flex items-center gap-1.5 text-sm font-medium px-3 py-2 rounded-md"
           style="color: hsl(var(--destructive)); background-color: hsl(var(--destructive) / 0.1);">
          <i data-lucide="credit-card" class="w-4 h-4" aria-hidden="true"></i>Block Card
        </a>
        <a href="#complaints" class="flex items-center gap-1.5 text-sm font-medium px-3 py-2 rounded-md"
           style="color: hsl(var(--destructive)); background-color: hsl(var(--destructive) / 0.1);">
          <i data-lucide="alert-triangle" class="w-4 h-4" aria-hidden="true"></i>Complaint
        </a>
      </div>

      <!-- Home -->
      <div class="border-b" style="border-color: hsl(var(--border));">
        <a href="<?= site_url('/') ?>" class="block py-3 px-2 font-medium tap-target" style="color: hsl(var(--foreground));">Home</a>
      </div>

      <!-- About submenu -->
      <div class="border-b" style="border-color: hsl(var(--border));">
        <button data-mobile-submenu-btn="about" class="w-full flex items-center justify-between py-3 px-2 font-medium tap-target" style="color: hsl(var(--foreground));" aria-expanded="false">
          About <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"></i>
        </button>
        <div id="mobile-sub-about" class="hidden pb-3 pl-4 animate-fade-in" data-mobile-sub>
          <a href="#about"      class="block py-2 px-2 text-sm transition-colors mobile-sub-link">About the Bank</a>
          <a href="#board"      class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Board of Directors</a>
          <a href="#management" class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Management</a>
          <a href="#awards"     class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Awards &amp; Recognition</a>
          <a href="#gallery"    class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Gallery</a>
        </div>
      </div>

      <!-- Banking submenu -->
      <div class="border-b" style="border-color: hsl(var(--border));">
        <button data-mobile-submenu-btn="banking" class="w-full flex items-center justify-between py-3 px-2 font-medium tap-target" style="color: hsl(var(--foreground));" aria-expanded="false">
          Banking <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"></i>
        </button>
        <div id="mobile-sub-banking" class="hidden pb-3 pl-4 animate-fade-in" data-mobile-sub>
          <a href="#savings"        class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Savings Account</a>
          <a href="#fd"             class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Fixed Deposit</a>
          <a href="#vehicle-loan"   class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Vehicle Loan</a>
          <a href="#gold-loan"      class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Gold Loan</a>
          <a href="#agri"           class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Agri Finance</a>
          <a href="#emi-calculator" class="block py-2 px-2 text-sm transition-colors mobile-sub-link">EMI Calculator</a>
        </div>
      </div>

      <!-- Services submenu -->
      <div class="border-b" style="border-color: hsl(var(--border));">
        <button data-mobile-submenu-btn="services" class="w-full flex items-center justify-between py-3 px-2 font-medium tap-target" style="color: hsl(var(--foreground));" aria-expanded="false">
          Services <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"></i>
        </button>
        <div id="mobile-sub-services" class="hidden pb-3 pl-4 animate-fade-in" data-mobile-sub>
          <a href="#mobile-banking" class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Mobile Banking</a>
          <a href="#upi"            class="block py-2 px-2 text-sm transition-colors mobile-sub-link">UPI Service</a>
          <a href="#rtgs-neft"      class="block py-2 px-2 text-sm transition-colors mobile-sub-link">RTGS / NEFT</a>
          <a href="#lockers"        class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Lockers</a>
          <a href="#charges"        class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Service Charges</a>
        </div>
      </div>

      <!-- Contact submenu -->
      <div class="border-b" style="border-color: hsl(var(--border));">
        <button data-mobile-submenu-btn="contact" class="w-full flex items-center justify-between py-3 px-2 font-medium tap-target" style="color: hsl(var(--foreground));" aria-expanded="false">
          Contact <i data-lucide="chevron-down" class="w-4 h-4 transition-transform"></i>
        </button>
        <div id="mobile-sub-contact" class="hidden pb-3 pl-4 animate-fade-in" data-mobile-sub>
          <a href="#contact"        class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Contact Us</a>
          <a href="#branch-locator" class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Branch / ATM Locator</a>
          <a href="#complaints"     class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Lodge Complaint</a>
          <a href="#faq"            class="block py-2 px-2 text-sm transition-colors mobile-sub-link">FAQs</a>
          <a href="#downloads"      class="block py-2 px-2 text-sm transition-colors mobile-sub-link">Downloads</a>
        </div>
      </div>

      <a href="#mobile-banking" class="btn-accent text-center mt-4 block w-full">
        <i data-lucide="smartphone" class="w-4 h-4 inline mr-2" aria-hidden="true"></i>Digital Banking
      </a>
    </div>
  </nav>
</header>
