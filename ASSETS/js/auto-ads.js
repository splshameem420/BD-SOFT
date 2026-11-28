(function () {
    'use strict';

    // ==========================================
    // ১. কনফিগারেশন ও এক্সক্লুশন কন্ডিশন
    // ==========================================
    const AD_CONFIG = {
        enabled: true,
        maxAdsPerPage: 4, // প্রতি পেজে সর্বোচ্চ কতটি অটো অ্যাড বসবে
        minContentHeight: 350, // খুব ছোট পেজে অযথা অ্যাড না বসানোর জন্য (px)

        // যেসব পেজে কোনো অ্যাড দেখাবে না (URL Path, WordPress Body Class বা CSS Selector)
        exclude: {
            urlPaths: [
                '/login',
                '/register',
                '/wp-admin',
                '/privacy-policy',
                '/dmca',
                '/terms',
                '/contact',
                '/about'
            ],
            bodyClasses: [
                'error404',
                'page-template-no-ads',
                'logged-in' // চাইলে লগইন করা ইউজারদের অ্যাড বন্ধ রাখতে পারেন, না চাইলে মুছে দিন
            ],
            selectors: [
                '[data-disable-ads="true"]',
                '.no-ads-page'
            ]
        },

        // অ্যাড কোড স্লট (PHP থেকে window.BDSOFT_ADS দিলে সেটি নেবে, নাহলে নিচের ডিফল্ট কোড)

        slots: {
            native: (window.BDSOFT_ADS && typeof window.BDSOFT_ADS.native === 'string') ? window.BDSOFT_ADS.native.trim() : '',
            banner: (window.BDSOFT_ADS && typeof window.BDSOFT_ADS.banner === 'string') ? window.BDSOFT_ADS.banner.trim() : ''
        }
    };

    // ==========================================
    // ২. কন্ডিশন চেকার: এই পেজে অ্যাড দেখানো যাবে কি না
    // ==========================================
    function isAdAllowedOnThisPage() {
        if (!AD_CONFIG.enabled) return false;

        const currentPath = window.location.pathname.toLowerCase();
        const bodyClassList = document.body.classList;

        // ১) URL পাথ চেক
        const blockedByPath = AD_CONFIG.exclude.urlPaths.some(path =>
            currentPath === path.toLowerCase() || currentPath.startsWith(path.toLowerCase() + '/')
        );
        if (blockedByPath) return false;

        // ২) WordPress Body Class চেক (যেমন error404, page-id-12 ইত্যাদি)
        const blockedByClass = AD_CONFIG.exclude.bodyClasses.some(cls =>
            bodyClassList.contains(cls)
        );
        if (blockedByClass) return false;

        // ৩) পেজের ভেতর কোনো নির্দিষ্ট এলিমেন্ট থাকলে চেক
        const blockedBySelector = AD_CONFIG.exclude.selectors.some(sel =>
            document.querySelector(sel) !== null
        );
        if (blockedBySelector) return false;

        return true;
    }

    // ==========================================
    // ৩. অটোমেটিক CSS ইনজেকশন (JS নিজেই স্টাইল যোগ করবে)
    // ==========================================
    function injectAutoAdStyles() {
        if (document.getElementById('bdsoft-auto-ads-css')) return;

        const style = document.createElement('style');
        style.id = 'bdsoft-auto-ads-css';
        style.textContent = `
            .bdsoft-auto-ad-wrap {
                width: 100%;
                margin: 24px auto;
                padding: 12px 14px;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 10px;
                text-align: center;
                box-sizing: border-box;
                overflow: hidden;
                clear: both;
                transition: opacity 0.25s ease;
            }
            .bdsoft-auto-ad-label {
                display: block;
                font-size: 11px;
                letter-spacing: 0.8px;
                text-transform: uppercase;
                color: #8a94a6;
                margin: 0 0 8px 0;
                font-weight: 600;
            }
            .bdsoft-auto-ad-content {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
                min-height: 60px;
            }
            .bdsoft-auto-ad-content img,
            .bdsoft-auto-ad-content iframe {
                max-width: 100%;
                height: auto;
            }
            .bdsoft-ad-placeholder {
                width: 100%;
                padding: 18px;
                border: 1px dashed rgba(138, 148, 166, 0.35);
                border-radius: 6px;
                color: #8a94a6;
                font-size: 13px;
            }
            @media (max-width: 768px) {
                .bdsoft-auto-ad-wrap {
                    margin: 18px auto;
                    padding: 10px;
                    border-radius: 8px;
                }
            }
        `;
        document.head.appendChild(style);
    }

    // ==========================================
    // ৪. ডায়নামিক <script> এক্সিকিউশন হেল্পার
    // ==========================================
    function executeEmbeddedScripts(container) {
        const scripts = container.querySelectorAll('script');
        scripts.forEach(oldScript => {
            const newScript = document.createElement('script');
            Array.from(oldScript.attributes).forEach(attr => {
                newScript.setAttribute(attr.name, attr.value);
            });
            if (oldScript.src) {
                newScript.src = oldScript.src;
            } else {
                newScript.textContent = oldScript.textContent;
            }
            oldScript.parentNode.replaceChild(newScript, oldScript);
        });
    }

    // ==========================================
    // ৫. অ্যাড <div> তৈরি ও ইনসার্ট ফাংশন
    // ==========================================
    function createAdElement(type, index) {
        const wrapper = document.createElement('div');
        wrapper.className = `bdsoft-ad-box bdsoft-ad-${type} bdsoft-auto-ad-wrap`;
        wrapper.setAttribute('data-auto-ad-index', index);

        const label = document.createElement('span');
        label.className = 'bdsoft-auto-ad-label';
        label.textContent = 'Advertisement';

        const content = document.createElement('div');
        content.className = 'bdsoft-auto-ad-content';
        content.innerHTML = AD_CONFIG.slots[type] || AD_CONFIG.slots.banner;

        wrapper.appendChild(label);
        wrapper.appendChild(content);

        return wrapper;
    }

    // ==========================================
    // ৬. স্মার্ট প্লেসমেন্ট ইঞ্জিন (পুরো সাইটের জন্য)
    // ==========================================
    function autoPlaceAds() {
        if (!isAdAllowedOnThisPage()) return;

        injectAutoAdStyles();

        let insertedCount = 0;

        // কেস ১: হোমপেজ বা ক্যাটাগরি সেকশন (.home-category-block)
        const categoryBlocks = Array.from(document.querySelectorAll('.home-category-block'));
        if (categoryBlocks.length > 0) {
            const step = categoryBlocks.length <= 2 ? 1 : 2; // কম সেকশন থাকলে ১টার পর, বেশি থাকলে ২টার পর

            categoryBlocks.forEach((block, idx) => {
                const pos = idx + 1;
                const isLast = pos === categoryBlocks.length;

                if (!isLast && pos % step === 0 && insertedCount < AD_CONFIG.maxAdsPerPage) {
                    const adType = insertedCount % 2 === 0 ? 'native' : 'banner';
                    if (!AD_CONFIG.slots[adType]) return;
                    const adEl = createAdElement(adType, insertedCount + 1);
                    block.insertAdjacentElement('afterend', adEl);
                    executeEmbeddedScripts(adEl);
                    insertedCount++;
                }
            });
            return;
        }

        // কেস ২: সিঙ্গেল সফটওয়্যার/পোস্ট পেজ (আর্টিকেল প্যারাগ্রাফের মাঝে)
        const articleBody = document.querySelector('.entry-content, .post-content, .single-content, article');
        if (articleBody && articleBody.offsetHeight >= AD_CONFIG.minContentHeight) {
            const paragraphs = Array.from(articleBody.querySelectorAll('p')).filter(
                p => p.textContent.trim().length > 40
            );

            if (paragraphs.length >= 3) {
                const step = paragraphs.length <= 4 ? 2 : 3;
                paragraphs.forEach((p, idx) => {
                    const pos = idx + 1;
                    const isLast = pos === paragraphs.length;

                    if (!isLast && pos % step === 0 && insertedCount < AD_CONFIG.maxAdsPerPage) {
                        const adType = insertedCount % 2 === 0 ? 'banner' : 'native';
                        const adEl = createAdElement(adType, insertedCount + 1);
                        p.insertAdjacentElement('afterend', adEl);
                        executeEmbeddedScripts(adEl);
                        insertedCount++;
                    }
                });
                return;
            }
        }

        // কেস ৩: আর্কাইভ / সার্চ / অন্যান্য গ্রিড পেজ (.apps-grid)
        const appsGrids = Array.from(document.querySelectorAll('.apps-grid'));
        if (appsGrids.length > 0) {
            appsGrids.forEach((grid) => {
                if (insertedCount < AD_CONFIG.maxAdsPerPage) {
                    const adEl = createAdElement('native', insertedCount + 1);
                    grid.insertAdjacentElement('afterend', adEl);
                    executeEmbeddedScripts(adEl);
                    insertedCount++;
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', autoPlaceAds);
    } else {
        autoPlaceAds();
    }
})();