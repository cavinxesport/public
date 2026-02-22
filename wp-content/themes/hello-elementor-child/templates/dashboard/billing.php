<?php
// templates/dashboard/billing.php
if ( ! defined('ABSPATH') ) exit;

// sous-onglet actif
$sub = isset($_GET['sub']) ? sanitize_key($_GET['sub']) : 'overview';

// helper pour liens subtabs
function cavinx_billing_sublink(string $label, string $sub, string $current_sub): string {
  $url = esc_url( add_query_arg(['tab' => 'billing', 'sub' => $sub], get_permalink()) );
  $cls = 'cavinx-tabs__link' . ($sub === $current_sub ? ' is-active' : '');
  return '<a class="'. esc_attr($cls) .'" href="'. $url .'">'. esc_html($label) .'</a>';
}

// si tu veux réutiliser tes templates existants sans les modifier :
$templates_dir = __DIR__; // templates/dashboard

// Mock data for visual phase (backend wiring later)
$plan_name = 'Basic';
$days_left = 30;
$status = 'Active';
$expiry_date = wp_date('d/m/Y', strtotime('+30 days'));
$renew_date = wp_date('d/m/Y');
$payment_method = 'PayPal';
$benefits = [
  'Access to all lessons',
  'Track your achievements',
  'Personalized recommendations',
  'Exclusive Cavinx events',
];
?>

<div class="cavinx-panel">
  <div class="cavinx-panel__head">
    <div class="cavinx-panel__kicker">ACCOUNT</div>
    <div class="cavinx-panel__title">Billing</div>
    <div class="cavinx-panel__meta">Last connexion : <?php echo esc_html( wp_date('d/m/Y') ); ?></div>
  </div>

  <!-- Subtabs -->
  <div class="cavinx-tabs">
    <?php
      echo cavinx_billing_sublink('Overview', 'overview', $sub);
      echo cavinx_billing_sublink('Plans', 'plans', $sub);
      echo cavinx_billing_sublink('Invoices', 'invoices', $sub);
      echo cavinx_billing_sublink('Payment methods', 'methods', $sub);
    ?>
  </div>

  <div class="cavinx-card">
    <?php
      // Route vers tes pages existantes (Option A : on réutilise)
      switch ($sub) {
        case 'plans':
          ?>
          <section class="cavinx-billingPlans">
            <div class="cavinx-billingPlans__head">
              <div class="cavinx-billingPlans__title">Choose your membership</div>
              <div class="cavinx-billingPlans__meta">You can upgrade or downgrade anytime.</div>
            </div>

            <div class="cavinx-planGrid">
              <article class="cavinx-planCard">
                <div class="cavinx-planCard__name">Starter</div>
                <div class="cavinx-planCard__price">$19<span>/month</span></div>
                <ul class="cavinx-planCard__list">
                  <li>Access to core lessons</li>
                  <li>Progress tracking</li>
                  <li>Email support</li>
                </ul>
                <button class="cavinx-btn cavinx-btn--ghost" type="button">Choose Starter</button>
              </article>

              <article class="cavinx-planCard cavinx-planCard--featured">
                <div class="cavinx-planCard__badge">Most popular</div>
                <div class="cavinx-planCard__name">Pro</div>
                <div class="cavinx-planCard__price">$39<span>/month</span></div>
                <ul class="cavinx-planCard__list">
                  <li>Everything in Starter</li>
                  <li>Full learning library</li>
                  <li>Priority support</li>
                </ul>
                <button class="cavinx-btn" type="button">Choose Pro</button>
              </article>

              <article class="cavinx-planCard">
                <div class="cavinx-planCard__name">Elite</div>
                <div class="cavinx-planCard__price">$79<span>/month</span></div>
                <ul class="cavinx-planCard__list">
                  <li>Everything in Pro</li>
                  <li>1:1 monthly coaching call</li>
                  <li>Exclusive private events</li>
                </ul>
                <button class="cavinx-btn cavinx-btn--ghost" type="button">Choose Elite</button>
              </article>
            </div>
          </section>
          <?php
          break;

        case 'invoices':
          $invoices = [
            [
              'pack' => 'Pack Monster Hunter',
              'section' => 'learning',
              'tier' => 'Basic',
              'date' => '21/08/2024',
              'status' => 'Expired',
              'status_class' => 'is-expired',
              'expires' => '17/08/2025',
              'method' => 'Stripe',
            ],
            [
              'pack' => 'Pack Lollypop',
              'section' => 'shop',
              'tier' => 'Premium',
              'date' => '21/08/2024',
              'status' => 'Inactive',
              'status_class' => 'is-inactive',
              'expires' => '21/08/2025',
              'method' => 'Bank transfer',
            ],
            [
              'pack' => 'Pack Cavinx Core',
              'section' => 'ticket',
              'tier' => 'Pro',
              'date' => '13/09/2024',
              'status' => 'Active',
              'status_class' => 'is-active',
              'expires' => '13/09/2025',
              'method' => 'PayPal',
            ],
            [
              'pack' => 'Pack Event Access',
              'section' => 'ticket',
              'tier' => 'Basic',
              'date' => '03/10/2024',
              'status' => 'Active',
              'status_class' => 'is-active',
              'expires' => '03/10/2025',
              'method' => 'Stripe',
            ],
          ];
          ?>
          <section class="cavinx-invoices">
            <div class="cavinx-invoicesFilters">
              <input id="cavinxInvoiceSearch" class="cavinx-input cavinx-invoicesFilters__search" type="search" placeholder="Search pack...">

              <select id="cavinxInvoiceSection" class="cavinx-input cavinx-invoicesFilters__select">
                <option value="all">All sections</option>
                <option value="learning">Learning</option>
                <option value="shop">Shop</option>
                <option value="ticket">Ticket</option>
              </select>

              <input id="cavinxInvoiceDateFrom" class="cavinx-input cavinx-invoicesFilters__date" type="date">
              <input id="cavinxInvoiceDateTo" class="cavinx-input cavinx-invoicesFilters__date" type="date">

              <button id="cavinxInvoiceReset" class="cavinx-btn cavinx-btn--ghost cavinx-invoicesFilters__reset" type="button">Reset</button>
            </div>

            <div class="cavinx-invoices__scroll">
              <?php foreach ($invoices as $invoice): ?>
                <?php
                  $invoice_date_iso = '';
                  $invoice_date_obj = DateTime::createFromFormat('d/m/Y', $invoice['date']);
                  if ($invoice_date_obj) $invoice_date_iso = $invoice_date_obj->format('Y-m-d');
                ?>
                <article
                  class="cavinx-invoiceRow"
                  data-section="<?php echo esc_attr($invoice['section']); ?>"
                  data-date="<?php echo esc_attr($invoice_date_iso); ?>"
                  data-pack="<?php echo esc_attr(strtolower($invoice['pack'])); ?>">
                  <div class="cavinx-invoiceRow__item">
                    <div class="cavinx-invoiceRow__label"><?php echo esc_html($invoice['pack']); ?></div>
                    <div class="cavinx-invoiceRow__value"><?php echo esc_html($invoice['tier']); ?></div>
                    <div class="cavinx-invoiceRow__sub">Date: <?php echo esc_html($invoice['date']); ?></div>
                    <div class="cavinx-invoiceRow__sub">Section: <?php echo esc_html(ucfirst($invoice['section'])); ?></div>
                  </div>

                  <div class="cavinx-invoiceRow__item">
                    <div class="cavinx-invoiceRow__label">Status</div>
                    <div class="cavinx-invoiceRow__value cavinx-invoiceRow__status <?php echo esc_attr($invoice['status_class']); ?>">
                      <?php echo esc_html($invoice['status']); ?>
                    </div>
                  </div>

                  <div class="cavinx-invoiceRow__item">
                    <div class="cavinx-invoiceRow__label">Expiration date</div>
                    <div class="cavinx-invoiceRow__value"><?php echo esc_html($invoice['expires']); ?></div>
                  </div>

                  <div class="cavinx-invoiceRow__item">
                    <div class="cavinx-invoiceRow__label">Payment method</div>
                    <div class="cavinx-invoiceRow__value"><?php echo esc_html($invoice['method']); ?></div>
                    <button class="cavinx-invoiceRow__link" type="button">Download invoice</button>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </section>
          <?php
          break;

        case 'methods':
          $saved_methods = get_user_meta(get_current_user_id(), 'cavinx_stripe_payment_methods', true);
          if (!is_array($saved_methods)) $saved_methods = [];
          $default_id = (string) get_user_meta(get_current_user_id(), 'cavinx_stripe_default_payment_method', true);
          $default_method = null;
          foreach ($saved_methods as $method) {
            if (is_array($method) && (string)($method['id'] ?? '') === $default_id) {
              $default_method = $method;
              break;
            }
          }
          if (!$default_method && !empty($saved_methods) && is_array($saved_methods[0])) {
            $default_method = $saved_methods[0];
          }
          ?>
          <section class="cavinx-methods">
            <article class="cavinx-methodsMain">
              <div class="cavinx-methodsMain__head">
                <div class="cavinx-methodsMain__title">Default payment method</div>
                <span class="cavinx-methodsMain__badge">Default</span>
              </div>

              <div class="cavinx-methodsCard">
                <?php if ($default_method): ?>
                  <div class="cavinx-methodsCard__brand"><?php echo esc_html(ucfirst((string)($default_method['brand'] ?? 'Card'))); ?></div>
                  <div class="cavinx-methodsCard__number">•••• •••• •••• <?php echo esc_html((string)($default_method['last4'] ?? '')); ?></div>
                  <div class="cavinx-methodsCard__meta">
                    <span>Exp <?php echo esc_html((string)($default_method['exp'] ?? '')); ?></span>
                    <span>Saved on your account</span>
                  </div>
                <?php else: ?>
                  <div class="cavinx-methodsCard__brand">No default method</div>
                  <div class="cavinx-methodsCard__number">Add your first payment method</div>
                <?php endif; ?>
              </div>

              <div class="cavinx-methodsMain__actions">
                <?php if ($default_method && !empty($default_method['id'])): ?>
                  <button class="cavinx-btn cavinx-btn--ghost is-disabled" type="button" disabled>Already default</button>
                  <button class="cavinx-btn cavinx-btn--ghost" type="button" data-cavinx-method-remove data-method-id="<?php echo esc_attr((string)$default_method['id']); ?>">Remove</button>
                <?php else: ?>
                  <button class="cavinx-btn cavinx-btn--ghost is-disabled" type="button" disabled>No default method</button>
                <?php endif; ?>
              </div>
            </article>

            <article class="cavinx-methodsList">
              <div class="cavinx-methodsList__title">Saved methods</div>
              <div class="cavinx-methodsList__items">
                <?php if (!empty($saved_methods)): ?>
                  <?php foreach ($saved_methods as $method): ?>
                    <?php $method_id = (string)($method['id'] ?? ''); ?>
                    <?php $is_default = $method_id !== '' && $method_id === $default_id; ?>
                    <div class="cavinx-methodsList__row">
                      <div class="cavinx-methodsList__brand"><?php echo esc_html(ucfirst((string)($method['brand'] ?? 'Card'))); ?></div>
                      <div class="cavinx-methodsList__number">•••• <?php echo esc_html((string)($method['last4'] ?? '')); ?></div>
                      <div class="cavinx-methodsList__exp"><?php echo esc_html((string)($method['exp'] ?? '')); ?></div>
                      <div class="cavinx-methodsList__actions">
                        <?php if ($is_default): ?>
                          <span class="cavinx-methodsList__badge">Default</span>
                        <?php else: ?>
                          <button class="cavinx-methodsList__link" type="button" data-cavinx-method-set-default data-method-id="<?php echo esc_attr($method_id); ?>">Use</button>
                        <?php endif; ?>
                        <button class="cavinx-methodsList__link cavinx-methodsList__link--danger" type="button" data-cavinx-method-remove data-method-id="<?php echo esc_attr($method_id); ?>">Remove</button>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="cavinx-methodsList__row">
                    <div class="cavinx-methodsList__brand">No saved method yet</div>
                  </div>
                <?php endif; ?>
              </div>
            </article>

            <article class="cavinx-methodsAdd">
              <div class="cavinx-methodsAdd__title">Add a new card</div>
              <div class="cavinx-methodsAdd__meta">Secured by Stripe.</div>
              <div id="cavinxStripeCardElement" class="cavinx-methodsAdd__slot">Loading secure form…</div>
              <div id="cavinxStripeMessage" class="cavinx-methodsAdd__message" style="display:none;"></div>
              <button id="cavinxStripeAddMethod" class="cavinx-btn" type="button">Add payment method</button>
            </article>
          </section>
          <?php
          break;

        case 'overview':
        default:
          ?>
          <section class="cavinx-billingOverview">
            <div class="cavinx-billingOverview__top">
              <div class="cavinx-billingPill">
                <span class="cavinx-billingPill__tag"><?php echo esc_html(strtoupper($plan_name)); ?></span>
                <span class="cavinx-billingPill__meter" aria-hidden="true"></span>
                <span class="cavinx-billingPill__days"><?php echo esc_html($days_left); ?> days left</span>
              </div>
            </div>

            <div class="cavinx-billingMeta">
              <div class="cavinx-billingMeta__item">
                <div class="cavinx-billingMeta__label">Pack member learning</div>
                <div class="cavinx-billingMeta__value"><?php echo esc_html($plan_name); ?></div>
                <div class="cavinx-billingMeta__sub">Date: <?php echo esc_html($renew_date); ?></div>
              </div>

              <div class="cavinx-billingMeta__item">
                <div class="cavinx-billingMeta__label">Status</div>
                <div class="cavinx-billingMeta__value cavinx-billingMeta__value--ok"><?php echo esc_html($status); ?></div>
              </div>

              <div class="cavinx-billingMeta__item">
                <div class="cavinx-billingMeta__label">Expiration date</div>
                <div class="cavinx-billingMeta__value"><?php echo esc_html($expiry_date); ?></div>
              </div>

              <div class="cavinx-billingMeta__item">
                <div class="cavinx-billingMeta__label">Payment method</div>
                <div class="cavinx-billingMeta__value"><?php echo esc_html($payment_method); ?></div>
                <button class="cavinx-billingMeta__link" type="button">Download invoice</button>
              </div>

              <div class="cavinx-billingMeta__item cavinx-billingMeta__item--action">
                <button class="cavinx-billingDanger" type="button">Unsubscribe</button>
              </div>
            </div>

            <div class="cavinx-billingBenefits">
              <div class="cavinx-billingBenefits__title">Benefits</div>
              <ul class="cavinx-billingBenefits__list">
                <?php foreach ($benefits as $benefit): ?>
                  <li><?php echo esc_html($benefit); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </section>
          <?php
          break;
      }
    ?>
  </div>
</div>
