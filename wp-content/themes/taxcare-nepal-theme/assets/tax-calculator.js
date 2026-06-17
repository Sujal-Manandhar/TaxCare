document.addEventListener('DOMContentLoaded', function () {
  const root = document.getElementById('tax-calculator-root');
  if (!root) return;

  root.innerHTML = `
    <section class="section-padding bg-background">
      <div class="container-custom">
        <div class="mx-auto max-w-3xl text-center mb-12">
          <div class="mb-3 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-medium text-primary">
            Interactive Tool
          </div>
          <h1 class="text-4xl font-bold tracking-tight text-foreground md:text-5xl mb-4">
            Income Tax Calculator Nepal
          </h1>
          <p class="text-lg text-muted-foreground">
            Estimate your tax liability instantly based on the latest IRD tax slabs for Fiscal Year 2080/81 (2023/24).
          </p>
        </div>

        <div class="mx-auto max-w-6xl">
          <div class="grid gap-8 lg:grid-cols-5">
            <div class="lg:col-span-3">
              <div class="rounded-2xl border border-border bg-card shadow-soft overflow-hidden">
                <div class="border-b border-border bg-muted/30 px-6 py-4">
                  <div class="flex items-center justify-between gap-4">
                    <div>
                      <h2 class="text-2xl font-bold text-foreground">Tax Calculator</h2>
                      <p class="text-sm text-muted-foreground">Simple progressive tax estimate for individuals in Nepal.</p>
                    </div>
                    <div class="rounded-full bg-primary/10 px-3 py-1 text-xs font-semibold text-primary">
                      FY 2080/81
                    </div>
                  </div>
                </div>

                <div class="p-6 md:p-8">
                  <div class="grid gap-6 md:grid-cols-2">
                    <div>
                      <label class="mb-2 block text-sm font-medium text-foreground" for="income">Annual income (NPR)</label>
                      <input id="income" type="number" min="0" step="1" value="0" class="flex h-11 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none transition-colors focus:border-primary focus:ring-1 focus:ring-primary/20">
                    </div>

                    <div>
                      <label class="mb-2 block text-sm font-medium text-foreground" for="status">Filing status</label>
                      <select id="status" class="flex h-11 w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none transition-colors focus:border-primary focus:ring-1 focus:ring-primary/20">
                        <option value="individual">Individual</option>
                        <option value="married">Married</option>
                      </select>
                    </div>
                  </div>

                  <div class="mt-6 flex flex-wrap items-center gap-3">
                    <button id="calculate-tax" class="inline-flex h-11 items-center justify-center rounded-md bg-primary px-5 text-sm font-semibold text-primary-foreground shadow-sm transition-colors hover:bg-primary/90">
                      Calculate Tax
                    </button>
                    <button id="reset-tax" type="button" class="inline-flex h-11 items-center justify-center rounded-md border border-input bg-background px-5 text-sm font-semibold text-foreground transition-colors hover:bg-accent">
                      Reset
                    </button>
                  </div>

                  <div class="mt-8 rounded-2xl border border-border bg-muted/20 p-5">
                    <div class="mb-4 flex items-center gap-2">
                      <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calculator"><rect width="16" height="20" x="4" y="2" rx="2"></rect><line x1="8" x2="16" y1="6" y2="6"></line><line x1="16" x2="16" y1="14" y2="18"></line><path d="M16 10h.01"></path><path d="M12 10h.01"></path><path d="M8 10h.01"></path><path d="M12 14h.01"></path><path d="M8 14h.01"></path><path d="M12 18h.01"></path><path d="M8 18h.01"></path></svg>
                      </div>
                      <div>
                        <h3 class="font-semibold text-foreground">Estimated Result</h3>
                        <p class="text-xs text-muted-foreground">Your summary appears below after calculation.</p>
                      </div>
                    </div>

                    <div id="tax-result" class="space-y-3 text-sm text-muted-foreground">
                      <p>Enter your income and press calculate.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
              <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                <h3 class="mb-4 text-xl font-bold text-foreground">How It Works</h3>
                <div class="space-y-4 text-sm text-muted-foreground">
                  <p>We apply Nepal's progressive personal income tax slabs to your annual income.</p>
                  <p>The first slab is taxed at 1%, followed by higher bands at 10%, 20%, and 30%.</p>
                  <p>Married filing status uses a higher basic exemption threshold than individual filing.</p>
                </div>
              </div>

              <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
                <h3 class="mb-4 text-xl font-bold text-foreground">Tax Slabs</h3>
                <ul class="space-y-3 text-sm text-muted-foreground">
                  <li class="flex items-start gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-primary"></span><span>Up to NPR 6,00,000 - 1%</span></li>
                  <li class="flex items-start gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-primary"></span><span>NPR 6,00,001 to 8,00,000 - 10%</span></li>
                  <li class="flex items-start gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-primary"></span><span>NPR 8,00,001 to 11,00,000 - 20%</span></li>
                  <li class="flex items-start gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-primary"></span><span>Above NPR 11,00,000 - 30%</span></li>
                </ul>
              </div>
            </div>
          </div>

          <div class="mt-16 grid gap-8 lg:grid-cols-2">
            <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
              <h2 class="mb-4 text-2xl font-bold text-foreground">How to Use the Tax Calculator</h2>
              <p class="text-muted-foreground leading-relaxed">
                Our Nepal Income Tax Calculator helps salaried individuals and business owners estimate their tax obligations. Enter your annual income, choose your filing status, and review the estimated amount.
              </p>
              <ul class="mt-5 space-y-3 text-sm text-muted-foreground">
                <li><strong class="text-foreground">Step 1:</strong> Enter your total gross income.</li>
                <li><strong class="text-foreground">Step 2:</strong> Select your filing status.</li>
                <li><strong class="text-foreground">Step 3:</strong> Click Calculate Tax.</li>
                <li><strong class="text-foreground">Step 4:</strong> Review the summary and slab breakdown.</li>
              </ul>
            </div>

            <div class="rounded-2xl border border-border bg-card p-6 shadow-soft">
              <h2 class="mb-4 text-2xl font-bold text-foreground">Tax Slabs & Deductions</h2>
              <p class="text-muted-foreground leading-relaxed">
                Nepal follows a progressive tax system. For individuals, the first slab is taxed at a lower rate, and married filing status receives a higher exemption threshold.
              </p>

              <h3 class="mt-6 mb-3 text-lg font-bold text-foreground">Common Deductions & Exemptions</h3>
              <ul class="space-y-2 text-sm text-muted-foreground">
                <li><strong class="text-foreground">SSF Contribution:</strong> Exempts qualifying income from the 1% Social Security Tax.</li>
                <li><strong class="text-foreground">Life Insurance:</strong> Deductible up to Rs. 40,000 per annum.</li>
                <li><strong class="text-foreground">Medical Insurance:</strong> Deductible up to Rs. 20,000 per annum.</li>
                <li><strong class="text-foreground">Private Building Insurance:</strong> Deductible up to Rs. 5,000 for own property.</li>
                <li><strong class="text-foreground">Retirement Fund:</strong> Deductible up to Rs. 5,00,000 or 1/3 of assessable income.</li>
                <li><strong class="text-foreground">Medical Tax Credit:</strong> Up to Rs. 750 credit against tax liability.</li>
              </ul>
            </div>
          </div>

          <div class="mt-16 rounded-2xl bg-primary px-6 py-8 text-center text-primary-foreground md:px-10">
            <h2 class="mb-3 text-2xl font-bold md:text-3xl">Need Help With Your Taxes?</h2>
            <p class="mx-auto mb-6 max-w-2xl text-primary-foreground/80">
              If you want a personalized tax plan, our team can guide you through filings, deductions, and compliance.
            </p>
            <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
              <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="inline-flex items-center justify-center rounded-md bg-yellow-400 px-6 py-3 text-sm font-semibold text-gray-900 transition-colors hover:bg-yellow-300">
                Book Free Consultation
              </a>
              <a href="tel:+9779823405140" class="inline-flex items-center justify-center rounded-md border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-white/20">
                Call Now
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  `;

  function formatNpr(value) {
    return `NPR ${Math.round(value).toLocaleString('en-US')}`;
  }

  function computeTax(income, status) {
    const threshold = status === 'married' ? 600000 : 500000;
    const slabs = [
      { limit: 600000, rate: 0.01 },
      { limit: 800000, rate: 0.10 },
      { limit: 1100000, rate: 0.20 },
      { limit: Infinity, rate: 0.30 },
    ];

    let tax = 0;
    let previousLimit = 0;

    for (const slab of slabs) {
      const taxablePortion = Math.max(0, Math.min(income, slab.limit) - previousLimit);
      tax += taxablePortion * slab.rate;
      previousLimit = slab.limit;
      if (income <= slab.limit) break;
    }

    return {
      tax,
      threshold,
      netTaxableIncome: Math.max(0, income - threshold),
    };
  }

  const incomeInput = document.getElementById('income');
  const statusInput = document.getElementById('status');
  const result = document.getElementById('tax-result');
  const calculateButton = document.getElementById('calculate-tax');
  const resetButton = document.getElementById('reset-tax');

  function renderResult() {
    const income = Number(incomeInput.value || 0);
    const status = statusInput.value;
    const { tax, threshold, netTaxableIncome } = computeTax(income, status);

    result.innerHTML = `
      <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl bg-background p-4 border border-border">
          <p class="text-xs uppercase tracking-wider text-muted-foreground">Gross Income</p>
          <p class="mt-1 text-lg font-bold text-foreground">${formatNpr(income)}</p>
        </div>
        <div class="rounded-xl bg-background p-4 border border-border">
          <p class="text-xs uppercase tracking-wider text-muted-foreground">Basic Exemption</p>
          <p class="mt-1 text-lg font-bold text-foreground">${formatNpr(threshold)}</p>
        </div>
        <div class="rounded-xl bg-background p-4 border border-border">
          <p class="text-xs uppercase tracking-wider text-muted-foreground">Taxable Income</p>
          <p class="mt-1 text-lg font-bold text-foreground">${formatNpr(netTaxableIncome)}</p>
        </div>
        <div class="rounded-xl bg-primary/5 p-4 border border-primary/20">
          <p class="text-xs uppercase tracking-wider text-primary">Estimated Tax</p>
          <p class="mt-1 text-lg font-bold text-primary">${formatNpr(tax)}</p>
        </div>
      </div>
    `;
  }

  calculateButton.addEventListener('click', renderResult);

  resetButton.addEventListener('click', function () {
    incomeInput.value = '0';
    statusInput.value = 'individual';
    result.innerHTML = '<p>Enter your income and press calculate.</p>';
  });
});
