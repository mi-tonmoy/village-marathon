// Registration & bKash Test Payment Flow
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registrationForm');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step1Ind = document.getElementById('step1-indicator');
    const step2Ind = document.getElementById('step2-indicator');
    const step3Ind = document.getElementById('step3-indicator');

    let registrationData = {};

    const categoryNames = {
        full: 'ফুল ম্যারাথন (৪২.২ কিমি)',
        half: 'হাফ ম্যারাথন (২১.১ কিমি)',
        '10k': '১০ কিমি রান',
        '5k': '৫ কিমি ফান রান'
    };

    // Step 1: Form Submit
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const categorySelect = document.getElementById('category');
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            const price = selectedOption.getAttribute('data-price') || 0;

            registrationData = {
                fullName: document.getElementById('fullName').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                email: document.getElementById('email').value.trim(),
                nid: document.getElementById('nid').value.trim(),
                gender: document.getElementById('gender').value,
                dob: document.getElementById('dob').value,
                category: categorySelect.value,
                categoryName: categoryNames[categorySelect.value] || categorySelect.value,
                tshirt: document.getElementById('tshirt').value,
                address: document.getElementById('address').value.trim(),
                emergency: document.getElementById('emergency').value.trim(),
                price: parseInt(price),
                invoiceId: 'BM' + Date.now().toString().slice(-8)
            };

            // Show summary
            document.getElementById('summaryDetails').innerHTML = `
                <div class="summary-row"><span>নাম</span><span>${registrationData.fullName}</span></div>
                <div class="summary-row"><span>মোবাইল</span><span>${registrationData.phone}</span></div>
                <div class="summary-row"><span>ক্যাটাগরি</span><span>${registrationData.categoryName}</span></div>
                <div class="summary-row"><span>টি-শার্ট</span><span>${registrationData.tshirt}</span></div>
                <div class="summary-row"><span>ইনভয়েস নং</span><span>${registrationData.invoiceId}</span></div>
            `;
            document.getElementById('totalAmount').textContent = '৳ ' + registrationData.price.toLocaleString('bn-BD');

            // Switch to step 2
            step1.classList.remove('active');
            step2.classList.add('active');
            step1Ind.classList.remove('active');
            step1Ind.classList.add('completed');
            step2Ind.classList.add('active');

            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Back button
    const backBtn = document.getElementById('backToForm');
    if (backBtn) {
        backBtn.addEventListener('click', function () {
            step2.classList.remove('active');
            step1.classList.add('active');
            step2Ind.classList.remove('active');
            step1Ind.classList.remove('completed');
            step1Ind.classList.add('active');
        });
    }

    // ===== bKash Test Payment Simulation =====
    const payBtn = document.getElementById('payWithBkash');
    const modal = document.getElementById('bkashModal');
    const modalBody = document.getElementById('modalBody');
    const closeModal = document.getElementById('closeModal');

    if (payBtn) {
        payBtn.addEventListener('click', function () {
            openBkashModal();
        });
    }

    if (closeModal) {
        closeModal.addEventListener('click', function () {
            modal.classList.remove('show');
        });
    }

    // Close modal on outside click
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.remove('show');
            }
        });
    }

    function openBkashModal() {
        modal.classList.add('show');
        showWalletStep();
    }

    function showWalletStep() {
        modalBody.innerHTML = `
            <div class="bkash-step">
                <h3>বিকাশ নম্বর দিন</h3>
                <p>টেস্ট ওয়ালেট নম্বর ব্যবহার করুন</p>
                <input type="tel" class="bkash-input" id="bkashWallet" placeholder="01XXXXXXXXX" maxlength="11" value="01770618575">
                <button class="bkash-btn" id="btnConfirmWallet">এগিয়ে যান</button>
            </div>
        `;
        document.getElementById('btnConfirmWallet').addEventListener('click', function () {
            const wallet = document.getElementById('bkashWallet').value.trim();
            if (!/^01[3-9]\d{8}$/.test(wallet)) {
                alert('সঠিক বিকাশ নম্বর দিন (11 ডিজিট)');
                return;
            }
            showPinStep(wallet);
        });
    }

    function showPinStep(wallet) {
        modalBody.innerHTML = `
            <div class="bkash-step">
                <h3>পিন দিন</h3>
                <p>${wallet} নম্বরে পিন দিন</p>
                <p style="font-size:0.85rem;color:#888;">টেস্ট PIN: 12121</p>
                <input type="password" class="bkash-input" id="bkashPin" placeholder="***** " maxlength="5">
                <button class="bkash-btn" id="btnConfirmPin">কনফার্ম</button>
            </div>
        `;
        document.getElementById('btnConfirmPin').addEventListener('click', function () {
            const pin = document.getElementById('bkashPin').value;
            if (pin !== '12121') {
                alert('ভুল পিন! টেস্ট PIN: 12121');
                return;
            }
            showOtpStep(wallet);
        });
    }

    function showOtpStep(wallet) {
        modalBody.innerHTML = `
            <div class="bkash-step">
                <h3>OTP দিন</h3>
                <p>${wallet} নম্বরে পাঠানো OTP দিন</p>
                <p style="font-size:0.85rem;color:#888;">টেস্ট OTP: 123456</p>
                <input type="text" class="bkash-input" id="bkashOtp" placeholder="******" maxlength="6">
                <button class="bkash-btn" id="btnConfirmOtp">পেমেন্ট সম্পন্ন করুন</button>
            </div>
        `;
        document.getElementById('btnConfirmOtp').addEventListener('click', function () {
            const otp = document.getElementById('bkashOtp').value;
            if (otp !== '123456') {
                alert('ভুল OTP! টেস্ট OTP: 123456');
                return;
            }
            processPayment();
        });
    }

    function processPayment() {
        modalBody.innerHTML = `
            <div class="bkash-step">
                <div class="loading-spinner"></div>
                <h3>পেমেন্ট প্রসেস হচ্ছে...</h3>
                <p>অনুগ্রহ করে অপেক্ষা করুন</p>
            </div>
        `;

        // Simulate API delay
        setTimeout(function () {
            modalBody.innerHTML = `
                <div class="bkash-step">
                    <div style="font-size:3.5rem;color:#00a651;margin-bottom:12px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>পেমেন্ট সফল!</h3>
                    <p>৳ ${registrationData.price.toLocaleString('bn-BD')} সফলভাবে পরিশোধ হয়েছে</p>
                    <p style="font-size:0.9rem;color:#888;margin-top:8px;">ট্রানজেকশন আইডি: TXN${Date.now().toString().slice(-10)}</p>
                    <button class="bkash-btn" id="btnDone" style="margin-top:20px;">ঠিক আছে</button>
                </div>
            `;
            document.getElementById('btnDone').addEventListener('click', function () {
                modal.classList.remove('show');
                showSuccess();
            });
        }, 2000);
    }

    function showSuccess() {
        const txnId = 'TXN' + Date.now().toString().slice(-10);
        const now = new Date();
        const dateStr = now.toLocaleDateString('bn-BD', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        document.getElementById('successDetails').innerHTML = `
            <div class="row"><span>রেজিস্ট্রেশন আইডি</span><strong>${registrationData.invoiceId}</strong></div>
            <div class="row"><span>নাম</span><strong>${registrationData.fullName}</strong></div>
            <div class="row"><span>মোবাইল</span><strong>${registrationData.phone}</strong></div>
            <div class="row"><span>ক্যাটাগরি</span><strong>${registrationData.categoryName}</strong></div>
            <div class="row"><span>টি-শার্ট সাইজ</span><strong>${registrationData.tshirt}</strong></div>
            <div class="row"><span>পরিশোধিত টাকা</span><strong style="color:var(--primary)">৳ ${registrationData.price.toLocaleString('bn-BD')}</strong></div>
            <div class="row"><span>ট্রানজেকশন আইডি</span><strong>${txnId}</strong></div>
            <div class="row"><span>তারিখ</span><strong>${dateStr}</strong></div>
            <div class="row"><span>স্ট্যাটাস</span><strong style="color:var(--success)">সফল (টেস্ট মোড)</strong></div>
        `;

        // Save to localStorage for demo
        const allRegs = JSON.parse(localStorage.getItem('marathon_registrations') || '[]');
        allRegs.push({ ...registrationData, txnId, date: now.toISOString(), status: 'success_test' });
        localStorage.setItem('marathon_registrations', JSON.stringify(allRegs));

        step2.classList.remove('active');
        step3.classList.add('active');
        step2Ind.classList.remove('active');
        step2Ind.classList.add('completed');
        step3Ind.classList.add('active');

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});
