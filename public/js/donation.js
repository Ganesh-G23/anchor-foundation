(function () {
  function csrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute("content") : "";
  }

  function loadScript(src) {
    return new Promise(function (resolve, reject) {
      if (document.querySelector('script[data-pg-src="' + src + '"]')) {
        resolve();
        return;
      }
      var el = document.createElement("script");
      el.src = src;
      el.async = true;
      el.dataset.pgSrc = src;
      el.onload = function () { resolve(); };
      el.onerror = function () { reject(new Error("Failed to load " + src)); };
      document.body.appendChild(el);
    });
  }

  async function postJson(url, payload) {
    var response = await fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
        "X-CSRF-TOKEN": csrfToken(),
        "X-Requested-With": "XMLHttpRequest",
      },
      body: JSON.stringify(payload),
    });
    return response.json();
  }

  async function initiateCashfreePayment(options, mode) {
    try {
      var verifyOrder = options.verifyOrder;
      var checkoutOptions = Object.assign({}, options);
      delete checkoutOptions.verifyOrder;
      await loadScript("https://sdk.cashfree.com/js/v3/cashfree.js");
      var Cashfree = window.Cashfree;
      if (!Cashfree) return null;
      var cashfree = Cashfree({ mode: mode || "production" });
      var result = await cashfree.checkout(Object.assign({}, checkoutOptions, { redirectTarget: "_modal" }));
      if (result && result.paymentDetails && verifyOrder) {
        await verifyOrder({ order_id: options.order_id });
      }
    } catch (error) {
      console.error("Error initiating Cashfree payment:", error);
      return null;
    }
  }

  async function initiateRazorpayPayment(options) {
    try {
      var verifyOrder = options.verifyOrder;
      if (!window.Razorpay) {
        await loadScript("https://checkout.razorpay.com/v1/checkout.js");
      }
      var razorpayOptions = Object.assign({}, options, {
        handler: async function (response) {
          if (verifyOrder) {
            await verifyOrder({
              razorpay_payment_id: response && response.razorpay_payment_id,
              razorpay_signature: response && response.razorpay_signature,
              razorpay_order_id: response && response.razorpay_order_id,
              payment_response: response,
            });
          }
        },
      });
      delete razorpayOptions.verifyOrder;
      var rzpay = new window.Razorpay(razorpayOptions);
      rzpay.on("payment.failed", async function (response) {
        if (verifyOrder) {
          await verifyOrder({
            razorpay_payment_id: response && response.razorpay_payment_id,
            razorpay_signature: response && response.razorpay_signature,
            razorpay_order_id: response && response.razorpay_order_id,
            payment_response: response,
          });
        }
      });
      rzpay.open();
    } catch (error) {
      console.error("Error initiating Razorpay payment:", error);
      return null;
    }
  }

  function initDonationModal() {
    var modal = document.getElementById("donationModal");
    if (!modal) return;

    var amountBtns = modal.querySelectorAll(".amount-btn");
    var amountInput = modal.querySelector("[name='amount']");
    var paymentOptions = modal.querySelectorAll(".payment-option");
    var paymentInput = modal.querySelector("[name='payment_method']");
    var donateBtn = modal.querySelector("[data-donate-submit]");
    var form = modal.querySelector("#donation-form");

    amountBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        amountBtns.forEach(function (b) { b.classList.remove("active"); });
        btn.classList.add("active");
        if (amountInput) amountInput.value = btn.getAttribute("data-amount");
      });
    });

    if (amountInput) {
      amountInput.addEventListener("input", function () {
        var val = String(amountInput.value);
        amountBtns.forEach(function (b) {
          b.classList.toggle("active", b.getAttribute("data-amount") === val);
        });
      });
    }

    paymentOptions.forEach(function (option) {
      option.addEventListener("click", function () {
        paymentOptions.forEach(function (o) { o.classList.remove("active"); });
        option.classList.add("active");
        if (paymentInput) paymentInput.value = option.getAttribute("data-method");
      });
    });

    async function handleDonate() {
      if (!form || !donateBtn) return;
      var donationId = modal.getAttribute("data-donation-id");
      var donationTypeId = Number(modal.getAttribute("data-donation-type-id") || 2);
      var initiateUrl = modal.getAttribute("data-initiate-url");
      var verifyRazorpayUrl = modal.getAttribute("data-verify-razorpay-url");
      var verifyCashfreeUrl = modal.getAttribute("data-verify-cashfree-url");
      var redirectUrl = modal.getAttribute("data-redirect-url");
      var amount = Number((amountInput && amountInput.value) || 0);
      var donorName = (form.querySelector("[name='donor_name']") || {}).value || "";
      var donorEmail = (form.querySelector("[name='donor_email']") || {}).value || "";
      var donorContact = (form.querySelector("[name='donor_contact']") || {}).value || "";
      var isAnonymous = form.querySelector("[name='is_anonymous']");
      var paymentMethod = (paymentInput && paymentInput.value) || "upi";

      if (!amount || amount <= 0) {
        alert("Please enter a donation amount.");
        return;
      }
      if (!donorName.trim() || !donorEmail.trim() || !donorContact.trim()) {
        alert("Please fill name, email and mobile number.");
        return;
      }

      donateBtn.disabled = true;
      var originalText = donateBtn.textContent;
      donateBtn.textContent = "Processing...";

      try {
        var res = await postJson(initiateUrl, {
          donation_type_id: donationTypeId,
          donation_id: donationId,
          donor_name: donorName,
          donor_email: donorEmail,
          donor_contact: donorContact,
          amount: amount,
          is_anonymous: isAnonymous && isAnonymous.checked ? 1 : 0,
          payment_method: paymentMethod,
        });

        if (!res || !res.success) {
          alert((res && (res.error || res.msg)) || "Unable to initiate donation.");
          return;
        }

        var data = res.data || {};
        var gateway = String(data.gateway || "").toLowerCase();

        var verifyRazorpayOrder = async function (payload) {
          var verify = await postJson(verifyRazorpayUrl, payload);
          if (verify && verify.success) {
            window.location.href = redirectUrl;
          }
        };
        var verifyCashfreeOrder = async function (payload) {
          var verify = await postJson(verifyCashfreeUrl, payload);
          if (verify && verify.success) {
            window.location.href = redirectUrl;
          }
        };

        if (gateway === "razorpay") {
          var gatewayOptions = Object.assign({}, data.gateway_options || {}, {
            verifyOrder: verifyRazorpayOrder,
          });
          await initiateRazorpayPayment(gatewayOptions);
        } else if (gateway === "cashfree") {
          var cashfreeOptions = Object.assign({}, data.gateway_options || {}, {
            verifyOrder: verifyCashfreeOrder,
          });
          await initiateCashfreePayment(cashfreeOptions, data.mode);
        }
      } catch (e) {
        console.error(e);
        alert("Failed to process donation.");
      } finally {
        donateBtn.disabled = false;
        donateBtn.textContent = originalText;
      }
    }

    if (donateBtn) {
      donateBtn.addEventListener("click", handleDonate);
    }
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initDonationModal);
  } else {
    initDonationModal();
  }
})();
