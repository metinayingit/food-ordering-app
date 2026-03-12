window.showToast = function (message) {
  const toast = document.getElementById("toast");
  if (toast) {
    toast.innerText = message;
    toast.className = "show";
    setTimeout(function () { toast.className = toast.className.replace("show", ""); }, 3000);
  }
};

document.addEventListener('DOMContentLoaded', () => {

  // 1. Sayfa Yönlendirme (Single Page Application - SPA Mantığı)
  window.showPage = function (pageId) {
    // Tüm sayfaları gizle
    document.querySelectorAll('.page-section').forEach(page => {
      page.style.display = 'none';
      page.classList.remove('active');
    });

    // Sadece istenen sayfayı göster
    const activePage = document.getElementById(pageId);
    if (activePage) {
      activePage.style.display = 'block';
      activePage.classList.add('active');
    }
  };

  // 2. Modal (Açılır Pencere) Yönetimi
  window.openModal = function (modalId) {
    document.getElementById(modalId).style.display = 'flex';
  };

  window.closeModal = function (modalId) {
    document.getElementById(modalId).style.display = 'none';
  };

  // 4. Dinamik Fiyat Hesaplama
  document.querySelectorAll('.item-form').forEach(form => {
    const qtyInput = form.querySelector('.quantity-input');
    const priceDisplay = form.querySelector('.dynamic-price');
    const basePrice = parseFloat(form.dataset.basePrice);
    const btnMinus = form.querySelector('.btn-minus');
    const btnPlus = form.querySelector('.btn-plus');
    const extraSelects = form.querySelectorAll('.extra-cost');

    const calculateTotal = () => {
      let currentQty = parseInt(qtyInput.value);
      let extraCost = 0;

      extraSelects.forEach(select => {
        extraCost += parseFloat(select.options[select.selectedIndex].dataset.price || 0);
      });

      let total = (basePrice + extraCost) * currentQty;
      // Dolar işareti başa alındı
      priceDisplay.textContent = '$' + total.toFixed(2);
    };

    btnPlus.addEventListener('click', (e) => {
      e.preventDefault();
      if (qtyInput.value < 10) {
        qtyInput.value = parseInt(qtyInput.value) + 1;
        calculateTotal();
      }
    });

    btnMinus.addEventListener('click', (e) => {
      e.preventDefault();
      if (qtyInput.value > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
        calculateTotal();
      }
    });

    extraSelects.forEach(select => {
      select.addEventListener('change', calculateTotal);
    });
  });

  const paymentMethodSelect = document.getElementById('payment_method');
  const ccFields = document.getElementById('cc-fields');
  // Kredi kartı inputlarını değişkene alıyoruz
  const ccInputs = [document.getElementById('cc_number'), document.getElementById('cc_expiry'), document.getElementById('cc_cvv')];

  if (paymentMethodSelect && ccFields) {
    paymentMethodSelect.addEventListener('change', function () {
      if (this.value === 'Credit Card') {
        ccFields.style.display = 'block';
        // Kredi kartı seçilirse inputları ZORUNLU yap
        ccInputs.forEach(input => input.setAttribute('required', 'true'));
      } else {
        ccFields.style.display = 'none';
        // Kapıda ödeme seçilirse zorunluluğu kaldır (Yoksa form gönderilmez)
        ccInputs.forEach(input => input.removeAttribute('required'));
      }
    });
  }

  // Sayfa ilk yüklendiğinde URL'de # varsa o sayfayı, yoksa Anasayfayı aç
  const hash = window.location.hash.replace('#', '');
  if (hash && document.getElementById(hash)) {
    showPage(hash);
  } else {
    showPage('home-page');
  }
});