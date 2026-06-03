<?php defined('CORE_FOLDER') OR exit('You can not get in here!'); ?>

<section class="cdg-page-head">
    <div class="cdg-container">
        <h1>Şifre Sıfırla</h1>
        <div class="breadcrumb">
            <a href="<?php echo APP_URI; ?>/">Anasayfa</a>
            <span class="sep">/</span>
            <span>Şifre Sıfırla</span>
        </div>
    </div>
</section>

<section class="cdg-section">
    <div class="cdg-container" style="max-width:480px;">

        <?php if(isset($error) && $error): ?>
            <div class="cdg-alert cdg-alert-error" style="margin-bottom:14px;"><i class="bi bi-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        <?php if(isset($success) && $success): ?>
            <div class="cdg-alert cdg-alert-success" style="margin-bottom:14px;"><i class="bi bi-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>

        <?php if(isset($user_id) && $user_id):
            // === ASAMA 2: Yeni sifre belirleme (token ile gelinen sayfa) ===
        ?>
        <div class="cdg-card" style="padding:36px;">
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#10b981,#34d399);color:#fff;display:inline-grid;place-items:center;font-size:28px;margin-bottom:12px;">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h2 style="margin-bottom:6px;">Yeni Şifrenizi Belirleyin</h2>
                <p class="text-muted" style="font-size:13px;">Hesabınıza giriş yapmak için yeni bir şifre oluşturun.</p>
            </div>

            <!--
                ONEMLI: Bu form artik WiseCP'nin mio-ajax motoruyla gonderiliyor
                (class="mio-ajax-form" + button type="button" class="mio-ajax-submit").
                Eski surumde duz POST yapildigi icin controller ham JSON dondurup
                "Invalid CSRF Token" hatasi veriyordu. Login/forget formlari zaten
                bu kalibi kullandigi icin calisiyordu; reset formu da artik ayni.
            -->
            <form action="<?php echo isset($controller_link) ? htmlspecialchars($controller_link, ENT_QUOTES | ENT_HTML5, 'UTF-8') : ''; ?>" method="POST" class="mio-ajax-form" id="Reset_Password_Form">
                <?php if(class_exists('Validation') && method_exists('Validation','get_csrf_token')) echo Validation::get_csrf_token('sign'); ?>

                <?php if(isset($by_name) && $by_name === 'mobile' && isset($security_question) && $security_question): ?>
                <div class="cdg-form-group">
                    <label class="cdg-form-label"><i class="bi bi-question-circle"></i> Güvenlik Sorusu</label>
                    <div style="font-size:13px;color:#475569;background:#f8fafc;padding:10px 12px;border-radius:8px;border:1px solid #e2e8f0;margin-bottom:8px;">
                        <?php echo htmlspecialchars($security_question, ENT_QUOTES | ENT_HTML5, 'UTF-8'); ?>
                    </div>
                    <input type="text" name="security_question_answer" class="cdg-form-control" placeholder="Cevabınız" required>
                </div>
                <?php endif; ?>

                <div class="cdg-form-group">
                    <label class="cdg-form-label">Yeni Şifre</label>
                    <div style="position:relative;">
                        <input type="password" name="password" id="cdg-rst-pw1" class="cdg-form-control" placeholder="En az 6 karakter" required minlength="6" autocomplete="new-password" oninput="cdgRstStrength()">
                        <button type="button" onclick="cdgRstToggle('cdg-rst-pw1','cdg-rst-eye1')" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:#64748b;cursor:pointer;padding:6px;">
                            <i class="bi bi-eye" id="cdg-rst-eye1"></i>
                        </button>
                    </div>
                    <div id="cdg-rst-strength" style="display:flex;gap:4px;margin-top:6px;">
                        <div class="cdg-rst-bar" style="flex:1;height:3px;background:#e2e8f0;border-radius:2px;"></div>
                        <div class="cdg-rst-bar" style="flex:1;height:3px;background:#e2e8f0;border-radius:2px;"></div>
                        <div class="cdg-rst-bar" style="flex:1;height:3px;background:#e2e8f0;border-radius:2px;"></div>
                        <div class="cdg-rst-bar" style="flex:1;height:3px;background:#e2e8f0;border-radius:2px;"></div>
                    </div>
                    <div id="cdg-rst-strength-text" style="font-size:11px;color:#64748b;margin-top:4px;">Şifre gücü: -</div>
                </div>

                <div class="cdg-form-group">
                    <label class="cdg-form-label">Yeni Şifre (Tekrar)</label>
                    <div style="position:relative;">
                        <input type="password" name="password_again" id="cdg-rst-pw2" class="cdg-form-control" placeholder="Şifreyi tekrar girin" required minlength="6" autocomplete="new-password" oninput="cdgRstMatch()">
                        <button type="button" onclick="cdgRstToggle('cdg-rst-pw2','cdg-rst-eye2')" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:#64748b;cursor:pointer;padding:6px;">
                            <i class="bi bi-eye" id="cdg-rst-eye2"></i>
                        </button>
                    </div>
                    <div id="cdg-rst-match" style="font-size:11px;margin-top:4px;display:none;"></div>
                </div>

                <button type="button" id="cdg-rst-submit" class="cdg-btn cdg-btn-primary mio-ajax-submit" style="width:100%;padding:13px;margin-top:8px;" mio-ajax-options='{"waiting_text":"Sifirlaniyor...","result":"reset_password_submit"}'>
                    <i class="bi bi-check2-circle"></i> Şifremi Sıfırla
                </button>

                <div class="error" id="Reset_Password_Form_output" style="display:none;text-align:center;color:#ef4444;margin-top:12px;font-weight:600;font-size:13px;"></div>
            </form>

            <!-- Basarili sifirlama gorunumu -->
            <div id="cdg-rst-success" style="display:none;text-align:center;padding:24px 0;">
                <i class="bi bi-check-circle-fill" style="font-size:60px;color:#10b981;"></i>
                <h3 style="margin:14px 0 6px;font-weight:700;">Şifreniz Güncellendi</h3>
                <p style="color:#64748b;font-size:13px;">Yeni şifrenizle giriş yapabilirsiniz. Yönlendiriliyorsunuz...</p>
            </div>

            <div class="text-center" style="font-size:13px;color:var(--cdg-muted);margin-top:18px;">
                <a href="<?php echo (class_exists('Controllers') && method_exists(Controllers::$init ?? null, 'CRLink') ? Controllers::$init->CRLink('sign-in') : '/sign-in'); ?>" style="font-weight:600;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Girişe dön
                </a>
            </div>
        </div>

        <script type="text/javascript">
        function cdgRstToggle(inpId, eyeId) {
            var inp = document.getElementById(inpId);
            var eye = document.getElementById(eyeId);
            if(!inp || !eye) return;
            if(inp.type === 'password') { inp.type = 'text'; eye.className = 'bi bi-eye-slash'; }
            else { inp.type = 'password'; eye.className = 'bi bi-eye'; }
        }
        function cdgRstStrength() {
            var pw = document.getElementById('cdg-rst-pw1').value;
            var bars = document.querySelectorAll('.cdg-rst-bar');
            var text = document.getElementById('cdg-rst-strength-text');
            var score = 0;
            if(pw.length >= 6) score++;
            if(pw.length >= 10) score++;
            if(/[A-Z]/.test(pw) && /[a-z]/.test(pw)) score++;
            if(/[0-9]/.test(pw) && /[^A-Za-z0-9]/.test(pw)) score++;
            var labels = ['Cok zayif', 'Zayif', 'Orta', 'Iyi', 'Cok guclu'];
            var colors = ['#ef4444', '#f59e0b', '#fbbf24', '#10b981', '#059669'];
            bars.forEach(function(b, i) {
                b.style.background = (i < score) ? colors[score] : '#e2e8f0';
            });
            text.textContent = 'Şifre gücü: ' + (pw.length === 0 ? '-' : labels[score] || '-');
            text.style.color = pw.length === 0 ? '#64748b' : colors[score];
        }
        function cdgRstMatch() {
            var pw1 = document.getElementById('cdg-rst-pw1').value;
            var pw2 = document.getElementById('cdg-rst-pw2').value;
            var match = document.getElementById('cdg-rst-match');
            if(!pw2) { match.style.display = 'none'; return; }
            match.style.display = 'block';
            if(pw1 === pw2) {
                match.innerHTML = '<i class="bi bi-check-circle"></i> Sifreler eslesiyor';
                match.style.color = '#10b981';
            } else {
                match.innerHTML = '<i class="bi bi-x-circle"></i> Sifreler eslesmiyor';
                match.style.color = '#ef4444';
            }
        }

        // Inline hata gostericisi (alert_error WiseCP global'i yoksa da calisir)
        function cdgRstError(msg) {
            var box = document.getElementById('Reset_Password_Form_output');
            if(box) { box.style.display = 'block'; box.innerHTML = msg; }
            if(typeof alert_error === 'function') { try { alert_error(msg, 5000); } catch(e) {} }
        }
        // Guvenli JSON parse
        function cdgRstParse(raw) {
            if(typeof raw === 'object') return raw;
            if(typeof getJson === 'function') { var g = getJson(raw); if(g && typeof g === 'object') return g; }
            try { return JSON.parse(raw); } catch(e) { return false; }
        }

        // mio-ajax sonuc callback'i — login/forget formlariyla ayni mantik
        function reset_password_submit(result) {
            if(result === '' || result === undefined) return;
            var solve = cdgRstParse(result);
            if(solve === false || solve === undefined || typeof solve !== 'object') {
                cdgRstError('Beklenmeyen yanit alindi. Lutfen tekrar deneyin.');
                return;
            }
            if(solve.status === 'error') {
                if(solve.js !== undefined && solve.js !== '') { try { eval(solve.js); } catch(e) {} }
                if(solve.for !== undefined && solve.for !== '') {
                    var f = document.querySelector('#Reset_Password_Form [name="' + solve.for + '"]');
                    if(f) { f.focus(); f.style.borderColor = '#ef4444'; }
                }
                cdgRstError(solve.message || 'Sifre sifirlanamadi.');
            } else if(solve.status === 'successful' || solve.status === 'success' || solve.status === 'sent' || solve.status === 'reset') {
                if(typeof $ === 'function') {
                    $('#Reset_Password_Form').fadeOut(300, function() { $('#cdg-rst-success').fadeIn(300); });
                } else {
                    document.getElementById('Reset_Password_Form').style.display = 'none';
                    document.getElementById('cdg-rst-success').style.display = 'block';
                }
                var url = (solve.redirect && solve.redirect !== '') ? solve.redirect : '<?php echo (class_exists('Controllers') && method_exists(Controllers::$init ?? null, 'CRLink') ? Controllers::$init->CRLink('sign-in') : '/sign-in'); ?>';
                setTimeout(function() { window.location.href = url; }, 1800);
            }
        }

        // Sifre dogrulamasi: gecersizse mio-ajax gonderimini engelle.
        // Dogrudan butona baglanan bu handler, document'a delege edilen
        // mio-ajax-submit handler'indan ONCE calisir; gecersizse
        // stopImmediatePropagation ile gonderimi durdurur.
        (function() {
            function bind() {
                var btn = document.getElementById('cdg-rst-submit');
                if(!btn) return;
                btn.addEventListener('click', function(e) {
                    var pw1 = (document.getElementById('cdg-rst-pw1') || {}).value || '';
                    var pw2 = (document.getElementById('cdg-rst-pw2') || {}).value || '';
                    if(pw1.length < 6) {
                        e.stopImmediatePropagation(); e.preventDefault();
                        cdgRstError('Sifre en az 6 karakter olmalidir.');
                        return false;
                    }
                    if(pw1 !== pw2) {
                        e.stopImmediatePropagation(); e.preventDefault();
                        cdgRstError('Sifreler eslesmiyor.');
                        return false;
                    }
                    var box = document.getElementById('Reset_Password_Form_output');
                    if(box) { box.style.display = 'none'; box.innerHTML = ''; }
                }, true); // capture: en erken asama
            }
            if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', bind);
            else bind();
        })();
        </script>

        <?php else:
            // === ASAMA 1: Forget password (email gir) ===
        ?>
        <div class="cdg-card" style="padding:36px;">
            <div style="text-align:center;margin-bottom:20px;">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#2E3B4E,#00D3E5);color:#fff;display:inline-grid;place-items:center;font-size:28px;margin-bottom:12px;">
                    <i class="bi bi-envelope-paper"></i>
                </div>
                <h2 style="margin-bottom:6px;">Şifrenizi mi unuttunuz?</h2>
                <p class="text-muted" style="font-size:13px;">E-posta adresinizi girin, size bir sıfırlama bağlantısı gönderelim.</p>
            </div>

            <form action="<?php echo isset($forget_password_link) ? htmlspecialchars($forget_password_link, ENT_QUOTES | ENT_HTML5, 'UTF-8') : ''; ?>" method="POST" class="mio-ajax-form" id="ForgotPassword_Form">
                <?php if(class_exists('Validation') && method_exists('Validation','get_csrf_token')) echo Validation::get_csrf_token('sign'); ?>

                <div class="cdg-form-group">
                    <label class="cdg-form-label">E-posta Adresi</label>
                    <input type="email" name="email" class="cdg-form-control" placeholder="ornek@email.com" required autofocus>
                </div>

                <button type="button" id="cdg-fgt-submit" class="cdg-btn cdg-btn-primary mio-ajax-submit" style="width:100%;padding:13px;margin-top:8px;" mio-ajax-options='{"waiting_text":"Gonderiliyor...","result":"forget_request_submit"}'>
                    <i class="bi bi-envelope-arrow-up"></i> Sıfırlama Bağlantısı Gönder
                </button>

                <div class="error" id="ForgotPassword_Form_output" style="display:none;text-align:center;color:#ef4444;margin-top:12px;font-weight:600;font-size:13px;"></div>
            </form>

            <div id="cdg-fgt-success" style="display:none;text-align:center;padding:24px 0;">
                <i class="bi bi-check-circle-fill" style="font-size:60px;color:#10b981;"></i>
                <h3 style="margin:14px 0 6px;font-weight:700;">Bağlantı Gönderildi</h3>
                <p style="color:#64748b;font-size:13px;">Sıfırlama bağlantısı e-posta adresinize gönderildi. Spam klasörünü kontrol etmeyi unutmayın.</p>
            </div>

            <div style="margin-top:18px;padding:12px;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;font-size:12px;color:#64748b;">
                <i class="bi bi-info-circle"></i>
                E-postaniz birkac dakika icinde gelmediyse spam klasorunuze bakmayi unutmayin.
            </div>

            <div class="text-center" style="font-size:13px;color:var(--cdg-muted);margin-top:18px;">
                <a href="<?php echo (class_exists('Controllers') && method_exists(Controllers::$init ?? null, 'CRLink') ? Controllers::$init->CRLink('sign-in') : '/sign-in'); ?>" style="font-weight:600;text-decoration:none;">
                    <i class="bi bi-arrow-left"></i> Girişe dön
                </a>
                &nbsp;·&nbsp;
                <a href="<?php echo (class_exists('Controllers') && method_exists(Controllers::$init ?? null, 'CRLink') ? Controllers::$init->CRLink('sign-up') : '/sign-up'); ?>" style="font-weight:600;text-decoration:none;">
                    Hesap Oluştur
                </a>
            </div>
        </div>

        <script type="text/javascript">
        function cdgFgtParse(raw) {
            if(typeof raw === 'object') return raw;
            if(typeof getJson === 'function') { var g = getJson(raw); if(g && typeof g === 'object') return g; }
            try { return JSON.parse(raw); } catch(e) { return false; }
        }
        function cdgFgtError(msg) {
            var box = document.getElementById('ForgotPassword_Form_output');
            if(box) { box.style.display = 'block'; box.innerHTML = msg; }
            if(typeof alert_error === 'function') { try { alert_error(msg, 4000); } catch(e) {} }
        }
        function forget_request_submit(result) {
            if(result === '' || result === undefined) return;
            var solve = cdgFgtParse(result);
            if(solve === false || solve === undefined || typeof solve !== 'object') {
                cdgFgtError('Beklenmeyen yanit alindi. Lutfen tekrar deneyin.');
                return;
            }
            if(solve.status === 'error') {
                if(solve.js !== undefined && solve.js !== '') { try { eval(solve.js); } catch(e) {} }
                cdgFgtError(solve.message || 'Islem basarisiz.');
            } else if(solve.status === 'sent' || solve.status === 'successful' || solve.status === 'success') {
                if(typeof $ === 'function') {
                    $('#ForgotPassword_Form').fadeOut(400, function() { $('#cdg-fgt-success').fadeIn(400); });
                } else {
                    document.getElementById('ForgotPassword_Form').style.display = 'none';
                    document.getElementById('cdg-fgt-success').style.display = 'block';
                }
            }
        }
        </script>
        <?php endif; ?>

    </div>
</section>

<!--
    MIO-AJAX FALLBACK
    WiseCP'nin global MioAjaxElement fonksiyonu bu sayfada yuklu degilse
    .mio-ajax-submit butonlarini manuel jQuery AJAX ile gonderir.
    (sign-in.php icindeki ayni guvenlik agi mantigidir.)
-->
<script type="text/javascript">
(function() {
    function init() {
        if(typeof $ !== 'function') { return; }
        $(document).off('click.cdgmioreset', '.mio-ajax-submit').on('click.cdgmioreset', '.mio-ajax-submit', function(e) {
            e.preventDefault();
            var btn = $(this);
            if(btn.prop('disabled')) return false;

            var optsStr = btn.attr('mio-ajax-options') || '{}';
            var opts = {};
            try { opts = JSON.parse(optsStr); } catch(err) { console.error('mio-ajax-options parse:', err); }

            var form = btn.closest('form');
            if(form.length === 0) { console.error('Form bulunamadi'); return false; }

            // 1) WiseCP global motoru varsa onu kullan
            if(typeof MioAjaxElement === 'function') {
                try { MioAjaxElement(btn[0], $.extend({form: form}, opts)); return false; }
                catch(err) { console.warn('MioAjaxElement hata, fallback:', err); }
            }

            // 2) Manuel jQuery AJAX fallback
            var origHtml = btn.html();
            btn.prop('disabled', true).html((opts.waiting_text || 'Bekleyiniz...') + ' <i class="bi bi-three-dots"></i>');

            $.ajax({
                url: form.attr('action') || window.location.href,
                method: form.attr('method') || 'POST',
                data: form.serialize(),
                dataType: 'text',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(result) {
                    btn.prop('disabled', false).html(origHtml);
                    if(opts.result && typeof window[opts.result] === 'function') {
                        window[opts.result](result);
                    } else {
                        try {
                            var data = JSON.parse(result);
                            if((data.status === 'successful' || data.status === 'success') && data.redirect) { window.location.href = data.redirect; }
                            else if(data.status === 'error' && data.message) { alert(data.message); }
                        } catch(err) { console.log('Response:', result); }
                    }
                },
                error: function(xhr, status, err) {
                    btn.prop('disabled', false).html(origHtml);
                    console.error('AJAX hata:', status, err, xhr.responseText);
                    alert('Baglanti hatasi: ' + (xhr.responseText || err || 'Bilinmeyen hata'));
                }
            });

            return false;
        });
    }
    if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
</script>
