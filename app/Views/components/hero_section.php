<section id="home" class="relative overflow-hidden" aria-labelledby="hero-heading" style="background-color: hsl(var(--background));">
  <!-- Decorative blobs -->
  <div class="absolute inset-0" aria-hidden="true">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] rounded-full blur-3xl translate-x-1/3 -translate-y-1/3" style="background-color: hsl(var(--primary) / 0.05);"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] rounded-full blur-3xl -translate-x-1/3 translate-y-1/3" style="background-color: hsl(var(--secondary) / 0.05);"></div>
  </div>

  <div class="container-bank relative py-12 md:py-20 lg:py-24">
    <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

      <!-- Left content -->
      <div>
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-medium mb-6"
             style="background-color: hsl(var(--primary) / 0.08); color: hsl(var(--primary));">
          <i data-lucide="shield" class="w-4 h-4" aria-hidden="true"></i>
          Multi-State Scheduled Bank • Serving Since 1933
        </div>

        <h1 id="hero-heading" class="font-heading text-3xl sm:text-4xl md:text-5xl mb-5 leading-tight" style="color: hsl(var(--foreground));">
          Banking you can trust.
          <br />
          <span style="color: hsl(var(--primary));">Service that feels human.</span>
        </h1>

        <p class="text-lg max-w-xl mb-8 leading-relaxed" style="color: hsl(var(--muted-foreground));">
          Your trusted partner for Savings, Fixed Deposits, Loans, Agri Finance, MSME Banking &amp; Digital Payments.
          Committed to the people of Maharashtra and beyond.
        </p>

        <div class="flex flex-col sm:flex-row gap-3 mb-8">
          <a href="#products" class="btn-primary flex items-center justify-center gap-2">
            Explore Products <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
          </a>
          <a href="#branch-locator" class="btn-outline flex items-center justify-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4" aria-hidden="true"></i> Find Branch / ATM
          </a>
        </div>

        <!-- Hero Search -->
        <form id="hero-search-form" action="<?= site_url('search') ?>" method="get" role="search" class="max-w-lg">
          <label for="hero-search" class="sr-only">Search products, forms, rates, branches</label>
          <div class="relative">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 pointer-events-none" style="color: hsl(var(--muted-foreground));" aria-hidden="true"></i>
            <input id="hero-search" type="search" name="q"
                   placeholder="Search products, forms, rates, branch..."
                   maxlength="200"
                   class="w-full pl-12 pr-24 py-3.5 rounded-lg border shadow-sm text-base focus:outline-none focus:ring-2"
                   style="background-color: hsl(var(--card)); border-color: hsl(var(--border)); color: hsl(var(--foreground));"
                   autocomplete="off">
            <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 rounded-md font-medium tap-target text-sm transition-opacity hover:opacity-90"
                    style="background-color: hsl(var(--primary)); color: hsl(var(--primary-foreground));">
              Search
            </button>
          </div>
        </form>
      </div>

      <!-- Right – Trust cards (desktop only) -->
      <div class="hidden lg:grid grid-cols-2 gap-4">
        <div class="bank-card p-5 group">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background-color: hsl(var(--primary) / 0.1);">
            <i data-lucide="landmark" class="w-5 h-5" style="color: hsl(var(--primary));"></i>
          </div>
          <h3 class="font-semibold text-sm mb-1" style="color: hsl(var(--foreground));">Deposits</h3>
          <p class="text-xs" style="color: hsl(var(--muted-foreground));">FD rates up to 7.5% p.a.</p>
        </div>
        <div class="bank-card p-5 group">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background-color: hsl(var(--secondary) / 0.1);">
            <i data-lucide="hand-coins" class="w-5 h-5" style="color: hsl(var(--secondary));"></i>
          </div>
          <h3 class="font-semibold text-sm mb-1" style="color: hsl(var(--foreground));">Loans</h3>
          <p class="text-xs" style="color: hsl(var(--muted-foreground));">Starting from 8.5% p.a.</p>
        </div>
        <div class="bank-card p-5 group">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background-color: hsl(var(--primary) / 0.1);">
            <i data-lucide="smartphone" class="w-5 h-5" style="color: hsl(var(--primary));"></i>
          </div>
          <h3 class="font-semibold text-sm mb-1" style="color: hsl(var(--foreground));">Digital Payments</h3>
          <p class="text-xs" style="color: hsl(var(--muted-foreground));">UPI, RTGS, NEFT &amp; more</p>
        </div>
        <div class="bank-card p-5 group">
          <div class="w-10 h-10 rounded-lg flex items-center justify-center mb-3" style="background-color: hsl(var(--secondary) / 0.1);">
            <i data-lucide="shield" class="w-5 h-5" style="color: hsl(var(--secondary));"></i>
          </div>
          <h3 class="font-semibold text-sm mb-1" style="color: hsl(var(--foreground));">DICGC Insured</h3>
          <p class="text-xs" style="color: hsl(var(--muted-foreground));">Deposits insured up to ₹5 lakh</p>
        </div>
      </div>

    </div>
  </div>
</section>
