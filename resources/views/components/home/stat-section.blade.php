 <section class="bg-white py-24">
     <div class="max-w-7xl mx-auto px-4">


         <!-- Stats -->
         <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-8 text-center">
             <!-- Stat 1 -->
             <div>
                 <div class="text-5xl font-bold text-brand">
                     <span class="stat-number" data-target="18">0</span><span>+</span>
                 </div>
                 <p class="mt-2 text-lg font-medium text-gray-700">Years of Excellence</p>
             </div>

             <!-- Stat 2 -->
             <div>
                 <div class="text-5xl font-bold text-brand">
                     <span class="stat-number" data-target="3000">0</span><span>+</span>
                 </div>
                 <p class="mt-2 text-lg font-medium text-gray-700">Happy Students</p>
             </div>

             <!-- Stat 3 -->
             <div>
                 <div class="text-5xl font-bold text-brand">
                     <span class="stat-number" data-target="150">0</span><span>+</span>
                 </div>
                 <p class="mt-2 text-lg font-medium text-gray-700">Dedicated Teachers</p>
             </div>

             <!-- Stat 4 -->
             <div>
                 <div class="text-5xl font-bold text-brand">
                     <span class="stat-number" data-target="100">0</span><span>+</span>
                 </div>
                 <p class="mt-2 text-lg font-medium text-gray-700">Success Rate</p>
             </div>
         </div>
     </div>
 </section>

 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

 <script>
     gsap.registerPlugin(ScrollTrigger);

     document.addEventListener("DOMContentLoaded", () => {
         const statNumbers = document.querySelectorAll(".stat-number");

         statNumbers.forEach((el, index) => {
             const target = parseInt(el.getAttribute("data-target"));

             gsap.fromTo(el, {
                 textContent: 0
             }, {
                 textContent: target,
                 duration: 2,
                 ease: "power2.out",
                 snap: {
                     textContent: 1
                 },
                 scrollTrigger: {
                     trigger: el,
                     start: "top 90%",
                     toggleActions: "play none none reverse"
                 },
                 delay: index * 0.1,
                 onUpdate: function() {
                     el.textContent = Math.ceil(el.textContent);
                 }
             });
         });

         gsap.fromTo(".stat-number", {
             y: 30,
             opacity: 0,
         }, {
             y: 0,
             opacity: 1,
             duration: 1.2,
             ease: "power2.out",
             stagger: 0.2,
             scrollTrigger: {
                 trigger: ".stat-number",
                 start: "top 95%",
                 toggleActions: "play none none reverse"
             }
         });
     });
 </script>
