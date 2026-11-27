(function () {
    const btnOpen = document.getElementById("btnOpen");
    const coverScreen = document.getElementById("coverScreen");
    const invitation = document.getElementById("invitation");
    const musicToggle = document.getElementById("musicToggle");
    const weddingMusic = document.getElementById("weddingMusic");

    const musicIcon = '<svg width="18" height="18" viewBox="0 0 24 24" fill="#4A3640"><path d="M12 3v10.55A4 4 0 1 0 14 17V7h4V3z"/></svg>';
    let musicEnabled = false;

    const setMusicState = (playing) => {
        if (!musicToggle) return;
        musicToggle.innerHTML = musicIcon;
        musicToggle.setAttribute("aria-pressed", String(playing));
        musicToggle.classList.toggle("playing", playing);
    };

    const playMusic = async () => {
        if (!weddingMusic || !musicEnabled || document.hidden) return;
        try {
            await weddingMusic.play();
            setMusicState(true);
        } catch (_) {
            setMusicState(false);
        }
    };

    if (btnOpen && coverScreen && invitation) {
        btnOpen.addEventListener("click", async () => {
            coverScreen.classList.add("is-closing");
            invitation.style.display = "block";
            if (window.AOS) AOS.refresh();
            musicEnabled = true;
            await playMusic();
            setTimeout(() => { coverScreen.style.display = "none"; }, 5000);
        });

        btnOpen.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                btnOpen.click();
            }
        });
    }

    if (musicToggle) {
        setMusicState(false);
        musicToggle.addEventListener("click", async () => {
            if (musicEnabled) {
                musicEnabled = false;
                weddingMusic?.pause();
                setMusicState(false);
            } else {
                musicEnabled = true;
                await playMusic();
            }
        });
    }

    /* === COUNTDOWN === */
    const countdown = document.querySelector("[data-countdown-target]");
    const countdownTarget = Date.parse(countdown?.dataset.countdownTarget ?? "");

    if (countdown && Number.isFinite(countdownTarget)) {
        const countdownFields = countdown.querySelectorAll(".border h1");

        const updateCountdown = () => {
            const remaining = Math.max(0, countdownTarget - Date.now());
            const values = [
                Math.floor(remaining / 86400000),
                Math.floor((remaining % 86400000) / 3600000),
                Math.floor((remaining % 3600000) / 60000),
                Math.floor((remaining % 60000) / 1000)
            ];

            countdownFields.forEach((field, index) => {
                field.textContent = String(values[index]).padStart(2, "0");
            });
        };

        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    }

    /* === GIFT ACCORDION === */
    const giftToggle = document.getElementById("toggleBtn");
    const giftContent = document.getElementById("content");
    const giftInner = giftContent ? giftContent.querySelector(".accordion-inner") : null;
    const giftCards = document.querySelectorAll(".gift-cards > .gift-item");
    const giftToggleHTML = giftToggle ? giftToggle.innerHTML : "";
    let giftOpen = false;

    const syncGiftHeight = () => {
        if (!giftOpen || !giftInner) return;
        giftContent.style.maxHeight = giftInner.scrollHeight + "px";
    };

    if (giftToggle && giftContent) {
        giftToggle.setAttribute("aria-expanded", "false");
        giftToggle.setAttribute("aria-controls", "content");
        giftContent.style.maxHeight = "0px";

        giftToggle.addEventListener("click", () => {
            giftOpen = !giftOpen;
            giftContent.classList.toggle("active", giftOpen);
            giftToggle.setAttribute("aria-expanded", String(giftOpen));
            giftToggle.innerHTML = giftOpen ? '<i class="bi bi-x-lg"></i> Tutup' : giftToggleHTML;

            giftContent.style.maxHeight = giftOpen && giftInner ? giftInner.scrollHeight + "px" : "0px";

            giftCards.forEach((card) => {
                card.classList.remove("animate__zoomIn", "animate__zoomOut");
                card.classList.add("animate__animated", giftOpen ? "animate__zoomIn" : "animate__zoomOut");
            });

            if (window.AOS) AOS.refresh();
        });

        // Sesuaikan tinggi saat isi berubah atau layar di-resize
        if (window.ResizeObserver && giftInner) {
            new ResizeObserver(syncGiftHeight).observe(giftInner);
        } else {
            window.addEventListener("resize", syncGiftHeight);
        }
    }

    /* === COPY NOMOR REKENING === */
    document.querySelectorAll(".gift-copy-btn").forEach((btn) => {
        btn.addEventListener("click", async () => {
            const value = btn.getAttribute("data-copy") || "";
            if (!value) return;

            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                } else {
                    const temp = document.createElement("textarea");
                    temp.value = value;
                    temp.setAttribute("readonly", "");
                    temp.style.position = "absolute";
                    temp.style.left = "-9999px";
                    document.body.appendChild(temp);
                    temp.select();
                    document.execCommand("copy");
                    document.body.removeChild(temp);
                }

                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                btn.classList.add("copied");
                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.classList.remove("copied");
                }, 1800);
            } catch (_) {
                console.log("Gagal menyalin nomor.");
            }
        });
    });
})();
