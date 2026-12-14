<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Annual Calendar</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <section class="bg-white text-brand py-4">
            <div class="max-w-6xl mx-auto px-4">

                <div class="flex justify-end mb-3">
                    <button id="resetZoomBtn"
                        class="hidden bg-black bg-opacity-60 text-white text-2xl px-3 py-1 rounded-full hover:bg-opacity-80 transition">
                        &times;
                    </button>
                </div>


                <div class="relative overflow-auto mb-8 border rounded-lg image-zoom-container hidden md:block">
                    <!-- Reset / Close Button -->

                    <!-- Image -->
                    <img id="calendarImg" src="/image/CALENDAR 2025_FINAL.jpg" alt="Holiday List Banner"
                        class="block h-auto max-w-none"
                        style="width:100%; height:auto; cursor:zoom-in; user-select:none; -webkit-user-drag: none;" />
                </div>

                <!-- Holiday Image -->
                <div class="overflow-hidden mb-8 md:hidden">
                    <img src="/image/CALENDAR 2025_FINAL.jpg" alt="Holiday List Banner"
                        class="w-full h-auto object-cover" />
                </div>


                <!-- Holiday Info -->
                <div class="text-center max-w-3xl mx-auto">
                    <h3 class="text-2xl font-semibold mb-2">Annual Holiday Calendar - 2025</h3>
                    <p class="  mb-4">
                        Plan your academic year with ease. Our school observes national, regional, and special occasion
                        holidays to give students and staff well-deserved breaks.
                    </p>
                    <p class="text-sm text-gray-600 italic">
                        For any changes in the schedule, you will be notified via official communication channels.
                    </p>
                </div>

            </div>
        </section>

    </div>
</section>



<script>
    (function() {
        const img = document.getElementById('calendarImg');
        const container = img.parentElement;
        const resetBtn = document.getElementById('resetZoomBtn');

        let baseWidth = img.clientWidth;
        let scale = 1;
        const maxScale = 4;
        const step = 0.5;

        function setZoom(newScale, percentX = 0.5, percentY = 0.5) {
            newScale = Math.max(1, Math.min(maxScale, newScale));
            const newWidth = baseWidth * newScale;

            img.style.width = newWidth + 'px';
            img.style.cursor = newScale > 1 ? 'grab' : 'zoom-in';

            // toggle reset button
            if (newScale > 1) {
                resetBtn.classList.remove('hidden');
            } else {
                resetBtn.classList.add('hidden');
            }

            // adjust scroll so clicked point stays in view
            const containerWidth = container.clientWidth;
            const containerHeight = container.clientHeight;
            const newClickX = percentX * newWidth;
            const newClickY = percentY * img.clientHeight;

            const targetLeft = newClickX - containerWidth / 2;
            const targetTop = newClickY - containerHeight / 2;

            container.scrollLeft = targetLeft;
            container.scrollTop = targetTop;

            scale = newScale;
        }

        // click zoom
        img.addEventListener('click', (e) => {
            const rect = img.getBoundingClientRect();
            const offsetX = e.clientX - rect.left;
            const offsetY = e.clientY - rect.top;
            const percentX = offsetX / rect.width;
            const percentY = offsetY / rect.height;

            const newScale = scale < maxScale ? +(scale + step).toFixed(2) : 1;
            setZoom(newScale, newScale === 1 ? 0.5 : percentX, newScale === 1 ? 0.5 : percentY);
        });

        // reset zoom on button click
        resetBtn.addEventListener('click', () => {
            setZoom(1, 0.5, 0.5);
        });
    })();
</script>
