(function () {
    "use strict";

    /* ------------------------------------------------------------------
     * Nama tamu dari query string (?to=Nama)
     * ------------------------------------------------------------------ */
    var guestName = new URLSearchParams(window.location.search).get("to");
    var namaTamu = document.getElementById("namaTamu");

    if (namaTamu) {
        namaTamu.textContent = guestName || "Nama Tamu";
    }

    /* ------------------------------------------------------------------
     * Elemen utama
     * ------------------------------------------------------------------ */
    var btnOpen = document.getElementById("btnOpen");
    var coverScreen = document.getElementById("coverScreen");
    var invitation = document.getElementById("invitation");
    var musicToggle = document.getElementById("musicToggle");
    var weddingMusic = document.getElementById("weddingMusic");

    /* ------------------------------------------------------------------
     * Musik latar
     * ------------------------------------------------------------------ */
    var MUSIC_ICON =
        '<svg width="18" height="18" viewBox="0 0 24 24" fill="#FFFFFF"><path d="M12 3v10.55A4 4 0 1 0 14 17V7h4V3z"/></svg>';

    var musicEnabled = false;
    var hasMusic = !!(weddingMusic && weddingMusic.querySelector("source"));

    function setMusicButtonState(isPlaying) {
        if (!musicToggle) {
            return;
        }

        musicToggle.innerHTML = MUSIC_ICON;
        musicToggle.setAttribute("aria-pressed", String(isPlaying));

        if (isPlaying) {
            musicToggle.classList.add("playing");
        } else {
            musicToggle.classList.remove("playing");
        }
    }

    async function playMusicIfAllowed() {
        if (!hasMusic || !musicEnabled || document.hidden) {
            return;
        }

        try {
            await weddingMusic.play();
            setMusicButtonState(true);
        } catch (error) {
            setMusicButtonState(false);
        }
    }

    function pauseMusic() {
        if (!hasMusic) {
            return;
        }

        weddingMusic.pause();
        setMusicButtonState(false);
    }

    if (musicToggle) {
        if (hasMusic) {
            setMusicButtonState(false);
        } else {
            musicToggle.style.display = "none";
        }

        musicToggle.addEventListener("click", async function () {
            if (musicEnabled) {
                musicEnabled = false;
                pauseMusic();
            } else {
                musicEnabled = true;
                await playMusicIfAllowed();
            }
        });
    }

    /* ------------------------------------------------------------------
     * Buka undangan
     * ------------------------------------------------------------------ */
    if (btnOpen && coverScreen && invitation) {
        btnOpen.addEventListener("click", async function () {
            coverScreen.classList.add("is-closing");
            invitation.style.display = "block";

            if (window.AOS) {
                window.AOS.refresh();
            }

            musicEnabled = true;
            await playMusicIfAllowed();

            window.setTimeout(function () {
                coverScreen.style.display = "none";
            }, 5000);
        });

        btnOpen.addEventListener("keydown", function (event) {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                btnOpen.click();
            }
        });
    }

    document.addEventListener("visibilitychange", function () {
        if (document.hidden) {
            pauseMusic();
        } else if (musicEnabled) {
            playMusicIfAllowed();
        }
    });

    window.addEventListener("blur", function () {
        if (musicEnabled) {
            pauseMusic();
        }
    });

    window.addEventListener("focus", function () {
        if (musicEnabled && !document.hidden) {
            playMusicIfAllowed();
        }
    });

    /* ------------------------------------------------------------------
     * Countdown
     * ------------------------------------------------------------------ */
    var countdown = document.querySelector("[data-countdown-target]");
    var countdownTarget = Date.parse(countdown ? countdown.dataset.countdownTarget || "" : "");

    if (countdown && Number.isFinite(countdownTarget)) {
        var countdownFields = countdown.querySelectorAll(".border h1");

        var updateCountdown = function () {
            var remaining = Math.max(0, countdownTarget - Date.now());
            var values = [
                Math.floor(remaining / 86400000),
                Math.floor((remaining % 86400000) / 3600000),
                Math.floor((remaining % 3600000) / 60000),
                Math.floor((remaining % 60000) / 1000),
            ];

            countdownFields.forEach(function (field, index) {
                field.textContent = String(values[index]).padStart(2, "0");
            });
        };

        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    }

    /* ------------------------------------------------------------------
     * Amplop digital (accordion + salin nomor)
     * ------------------------------------------------------------------ */
    var giftButton = document.getElementById("toggleBtn");
    var giftContent = document.getElementById("content");

    if (giftButton && giftContent && giftButton.type === "button") {
        giftButton.addEventListener("click", function () {
            giftContent.classList.toggle("active");
        });
    }

    function copyText(value) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(value);
        }

        return new Promise(function (resolve, reject) {
            try {
                var temp = document.createElement("textarea");
                temp.value = value;
                temp.setAttribute("readonly", "");
                temp.style.position = "absolute";
                temp.style.left = "-9999px";
                document.body.appendChild(temp);
                temp.select();
                document.execCommand("copy");
                document.body.removeChild(temp);
                resolve();
            } catch (error) {
                reject(error);
            }
        });
    }

    document.querySelectorAll(".gift-copy-btn").forEach(function (button) {
        button.addEventListener("click", function () {
            var value = button.getAttribute("data-copy") || "";

            if (!value) {
                return;
            }

            copyText(value)
                .then(function () {
                    button.textContent = "Tersalin";
                    button.classList.add("copied");
                    window.setTimeout(function () {
                        button.textContent = "Salin";
                        button.classList.remove("copied");
                    }, 1800);
                })
                .catch(function () {
                    button.textContent = "Gagal";
                    window.setTimeout(function () {
                        button.textContent = "Salin";
                    }, 1800);
                });
        });
    });
})();
