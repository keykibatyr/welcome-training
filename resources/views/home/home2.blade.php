@extends('layouts.app')

@section('content')
  {{-- Hero --}}
  <section class="h-screen bg-cover bg-center bg-fixed" style="background-image:url('/images/kmg_engineering_cover.jpeg')">
    <div class="h-screen flex flex-col bg-black/40 text-center">
      <div class="h-screen flex-grow flex flex-col items-center justify-center">
        <h1 class="text-6xl font-bold text-white w-1/2 ">
          Добро пожаловать в команду КМГ Инжиниринг!<br> 
        </h1>
      </div>

    <div class="h-full flex flex-col justify-center items-center pb-10">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-11 h-11 text-white">
      <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" />
    </svg>
  </div>

    </div>
  </section>

<section class="h-[85vh] bg-gray-200/75 flex flex-col items-center gap-20">
<div class="max-w-2xl mx-auto px-6 py-4 text-center pt-16 ">
    <p class="text-xl md:text-2xl font-semibold text-gray-900 leading-relaxed italic js-typograf">
      Рады видеть тебя среди людей, которые умеют не только работать, но и шутить — даже над дедлайнами.
Вы успешно прошли все этапы отбора, да, мы видели ваши старания, и теперь — вы часть большой команды, которая объединяет инженеров, аналитиков, управленцев и просто хороших людей.
    </p>

    <p class="mt-6 text-gray-700 leading-relaxed js-typograf">
Этот Welcome Book — ваш навигатор по компании: расскажет, как здесь все устроено, где искать ответы и почему у нас принято улыбаться даже если горят дедлайны.
    </p>
  </div>

    <div class="">
      <img src="/images/KMGE-logo-2.png" alt="Logo" class="h-40">
    </div>
</section>

  {{-- Content below --}}
  <section id="about" class="bg-white py-16">
    <div class="max-w-5xl mx-auto px-6">
      <h2 class="text-3xl flex justify-center items-center font-bold text-sky-700 mb-6">KMG Engineering</h2>

      <div class="prose max-w-none">
        {{-- Our Mission --}}
        <div class="bg-sky-50 p-6 rounded-lg mb-6">
          <h3 class="text-xl font-semibold text-sky-700 mb-3">О компании</h3>
          <p class="text-gray-700 js-typograf">
          В 2024 году КМГ Инжиниринг отметил 10 лет — возраст солидный, но мы все
          еще энергичны, любопытны и охотно пробуем новое. Мы гордимся тем, 
          что у нас работают те, кто был у истоков компании, и те, кто только начинает
          свой путь. Опыт и свежий взгляд — наша лучшая комбинация.
          </p>
        </div>

      <!-- Component: Carousel with indicators outside -->
        <div class="relative w-full glide-05">
    <!-- Slides -->
    <div class="overflow-hidden" data-glide-el="track">
        <ul class="relative w-full overflow-hidden p-0 whitespace-no-wrap flex flex-no-wrap [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
          <li><img src="/images/renat.png" class="w-full max-w-full max-h-full m-auto" /></li>
          <li><img src="/images/murat.png" class="w-full max-w-full max-h-full m-auto" /></li>
          <li><img src="/images/mardan.png" class="w-full max-w-full max-h-full m-auto" /></li>
          <li><img src="/images/bakyt.png" class="w-full max-w-full max-h-full m-auto" /></li>
          <li><img src="/images/uteev.png" class="w-full max-w-full max-h-full m-auto" /></li>
        </ul>
    </div>
    <!-- Indicators -->
    <div class="flex items-center justify-center w-full gap-2" data-glide-el="controls[nav]">
        <button class="p-4 group" data-glide-dir="=0" aria-label="goto slide 1"><span class="block w-2 h-2 transition-colors duration-300 rounded-full ring-1 ring-slate-700 bg-white/20 focus:outline-none"></span></button>
        <button class="p-4 group" data-glide-dir="=1" aria-label="goto slide 2"><span class="block w-2 h-2 transition-colors duration-300 rounded-full ring-1 ring-slate-700 bg-white/20 focus:outline-none"></span></button>
        <button class="p-4 group" data-glide-dir="=2" aria-label="goto slide 3"><span class="block w-2 h-2 transition-colors duration-300 rounded-full ring-1 ring-slate-700 bg-white/20 focus:outline-none"></span></button>
        <button class="p-4 group" data-glide-dir="=3" aria-label="goto slide 4"><span class="block w-2 h-2 transition-colors duration-300 rounded-full ring-1 ring-slate-700 bg-white/20 focus:outline-none"></span></button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.0.2/glide.js"></script>

<script>
    var glide05 = new Glide('.glide-05', {
        type: 'carousel',
        focusAt: 'center',
        perView: 3,
        autoplay: 3000,
        animationDuration: 700,
        gap: 24,
        classes: {
            activeNav: '[&>*]:bg-slate-700',
        },
        breakpoints: {
            1024: {
                perView: 2
            },
            640: {
                perView: 1
            }
        },
    });

    glide05.mount();
</script>

        {{-- Vision and Values Grid --}}
        <div class="grid md:grid-cols-2 gap-6 mb-6">
          <div class="bg-gradient-to-br from-sky-600 to-sky-700 text-white p-6 rounded-lg opacity-75">
              <div class="flex items-center gap-3 mb-2">
              <h4 class="font-semibold text-lg opacity-100">Головной офис</h4>

          <i class='fa fa-building' style='font-size:36px'></i>
            </div>
    
            <p class="text-sky-50">
             г. Астана.
            </p>
          </div>

          <div class="bg-gradient-to-br from-sky-600 to-sky-700 text-white p-6 rounded-lg opacity-75">
              <div class="flex items-center gap-3 mb-2">
              <h4 class="font-semibold text-lg opacity-100">Филлиалы</h4>

          <i class='fa fa-map-marker' style='font-size:36px'></i>
            </div>

            <p class="text-sky-50">
              гг. Актау и Атырау.
            </p>
          </div>
        </div>

        {{-- Company History --}}

        <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
        <h2 class="text-2xl font-semibold text-sky-700 mb-3 ">Структура компании</h2>
          <h3 class = "mb-2 text-lg font-medium text-heading">Деятельность «КМГ Инжиниринг» охватывает ключевые функциональные блоки нефтегазовой отрасли:</h3>
          <ul class="max-w-md space-y-2 text-body list-disc list-inside">
              <li>
                  Геологоразведка, разработка нефтегазовых месторождений
              </li>
              <li>
                  Добыча нефти и газа
              </li>
              <li>
                  Крупные нефтегазовые проекты
              </li>
               <li>
                  Развитие производственной системы
              </li>
               <li>
                 Информационные технологии
              </li>
               <li>
                  Низкоуглеродные технологии
              </li>
               <li>
                  Нефтепереработка и нефтегазохимия
              </li>
              <li>
                  Оценка инвестиционных проектов
              </li>
                <li>
                  Административный персонал
              </li>
          </ul>
          </div>

        {{-- Statistics Grid --}}
        <!-- <div class="grid md:grid-cols-3 gap-4 mt-8">
          <div class="text-center p-4 bg-sky-50 rounded-lg">
            <div class="text-3xl font-bold text-sky-600 mb-1">500+</div>
            <div class="text-sm text-gray-600">Projects Completed</div>
          </div>
          <div class="text-center p-4 bg-sky-50 rounded-lg">
            <div class="text-3xl font-bold text-sky-600 mb-1">100+</div>
            <div class="text-sm text-gray-600">Team Members</div>
          </div>
          <div class="text-center p-4 bg-sky-50 rounded-lg">
            <div class="text-3xl font-bold text-sky-600 mb-1">35+</div>
            <div class="text-sm text-gray-600">Years Experience</div>
          </div>
        </div>
      </div>
    </div> -->
  </section>


<section id = "content" class ="min-h-[150vh] flex flex-col bg-gray-200/75">

<h2 class="text-3xl flex justify-center items-center font-bold text-sky-700 pt-24">Содержанние</h2>
    <!-- Component: Colored Activity feed -->
<div class = "flex flex-1 items-center justify-center">
<ul aria-label="Colored activity feed" role="feed" class="relative flex flex-col gap-20 py-21 pl-8 before:absolute before:top-0 before:left-8 before:h-full before:border before:-translate-x-1/2 before:border-black-200 before:border-dashed after:absolute after:top-6 after:left-8 after:bottom-6 after:border after:-translate-x-1/2 after:border-black-200 ">
  <a href="#important" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 rounded-full ring-2 ring-black bg-sky-600 hover:bg-sky-900">
      1
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700"> Важное о компании </h4>
      <p class="text-sm text-slate-500">Рабочий график, про деньги и бонусы, соц поддержка, рабочее место, сервис, дресс код</p>
    </div>
  </li>
  </a>
  <a href="#corp_culture" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 rounded-full ring-2 ring-black bg-sky-600 hover:bg-sky-900 ">
        2
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700">  Корпоративная культура </h4>
      <p class="text-sm text-slate-500">Обращение к коллегам, глоссарий, этикет, конфиденциальность, праздники, дни рождении</p>
    </div>
  </li>
</a>
<a href="#information" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 rounded-full ring-2 ring-black bg-sky-600 hover:bg-sky-900 ">
        3
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700"> Информация о ресурсах и инструментах</h4>
      <p class="text-sm text-slate-500">Платформа ЕКС, связь и оргтехника, библеоткеа, парковка, доступ в офис </p>
    </div>
  </li>
  </a>
  <a href="#" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 rounded-full ring-2 ring-black bg-sky-600 hover:bg-sky-900 ">
        4
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700"> Кофе, плюшки и прочие радости </h4>
      <p class="text-sm text-slate-500">Инфо про кофе рум</p>
    </div>
  </li>
  </a>
  <a href="#first_day" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 rounded-full ring-2 ring-black bg-sky-600 hover:bg-sky-900 ">
          5
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700"> Твой первый рабочий день </h4>
      <p class="text-sm text-slate-500">Введение в рутину</p>
    </div>
  </li>
  </a>
  <a href="#" class="block">
  <li role="article" class="relative pl-8 ">
    <span class="absolute left-0 z-10 flex items-center justify-center w-10 h-10 text-white -translate-x-1/2 bg-sky-600 hover:bg-sky-900 rounded-full ring-2 ring-black ">
          6
    </span>
    <div class="flex flex-col flex-1 gap-0">
      <h4 class="text-xl font-medium text-slate-700"> Сылки на инфо-ресурсы </h4>
      <p class="text-sm text-slate-500"></p>
    </div>
  </li>
  </a>
</ul>
</div>
<!-- End Colored Activity feed -->
</section>


<section id="important" class="min-h-screen  flex flex-col items-center justify-center bg-neutral-50">

<div class= "flex flex-col items-center justify-center w-1/2 mb-15 pb-15">
<h2 class="text-3xl font-bold text-sky-700 mt-15">Важное о компании</h2>

<!-- <p class="text-body text-l text-slate-500 p-4 md:p-5">"Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
  sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation 
  ullamco laboris nisi ut 
  aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit 
  in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur 
  sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."
</p> -->
</div>

<div id="accordion-card" class = "w-1/2 pb-8">
  <h2 id="accordion-card-heading-1">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-1" aria-expanded="false" aria-controls="accordion-card-body-1">
      <span class = "text-lg font-bold">Рабочий график</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0 transition-transform duration-300 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-1" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-1">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Наш день начинается в 08:00 и заканчивается в 17:30.
        Звучит строго, но поверь — к этому ритму быстро привыкаешь.
        Перерыв на обед с 12:00 до 13:30</p>
      <p class="text-body">Некоторые считают, что самые сильные корпоративные связи завязываются как раз в очереди к микроволновке — и, возможно, они правы.</p>
    </div>
  </div>
  <h2 id="accordion-card-heading-2" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-2" aria-expanded="false" aria-controls="accordion-card-body-2">
      <span class = "text-lg font-bold">Про деньги и другие радости жизни</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-2" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-2">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Сразу к приятному - помимо оклада у нас есть ещё много всего интересного.
        Система вознаграждения в КМГИ, помимо должностного оклада, включает ряд стимулирующих выплат:
      </p>
         <ul class="ps-5 text-body list-disc">
        <li class="text-fg-brand ">Квартальная премия: в размере 1 оклада за достижение плановых показателей.</li>
        <li class="text-fg-brand ">Годовая премия: до 2-х окладов по итогам работы за год.</li>
        <li class="text-fg-brand ">Праздничные выплаты: к профессиональному празднику (День работников нефтяного комплекса) и Дню Независимости в размере 5 минимальных размеров месячной заработной платы (МРМЗП).</li>
        <li class="text-fg-brand ">Поддержка научной деятельности: доплаты за ученую степень (кандидат наук — 15%, доктор наук/PhD — 20%) и надбавки за публикацию статей.</li>
        <li class="text-fg-brand ">Доплаты до 30% от оклада за наставничество и внутреннее тренерство.</li>
        <li class="text-fg-brand ">Пособие к отпуску: материальная помощь в размере 2-х окладов для полноценного отдыха.</li>
      </ul>
      <p class="mb-2 text-body js-typograf"> <b>Примечание:</b> для сотрудников, перешедших из группы компаний АО НК «КазМунайГаз» или сектора аутстаффинга, выплата доступна через 6 месяцев работы, а для новых работников — через 12 месяцев.
Заработная плата выплачивается своевременно, не позднее первой декады следующего месяца.
      </p>
      
    </div>
  </div>
  <h2 id="accordion-card-heading-3" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none [&[aria-expanded='true']]:shadow-none" data-accordion-target="#accordion-card-body-3" aria-expanded="false" aria-controls="accordion-card-body-3">
      <span class = "text-lg font-bold">Социальная поддержка</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-3" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-3">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf"><b>Берегите себя и своих близких!</b> Мы за движение, здоровье и хорошее настроение поэтому для поддержания физической формы предусмотрено возмещение расходов на фитнес в размере до 220 000 тенге в год 
      (при наличии подтверждающих документов – договор, фискальный чек, выписка с банка об оплате).</p>
      <p class="mb-2 text-body">Дополнительные социальные гарантии:</p>
      <ul class="ps-5 text-body list-disc">
        <li class="text-fg-brand hover:underline">Выплаты при рождении ребенка (1 оклад, не более 200 МРП).</li>
        <li class="text-fg-brand hover:underline">Материальная помощь в сложных жизненных ситуациях (100 МРП).</li>
        <li class="text-fg-brand hover:underline">Выплаты при получении наград.</li>
        <li class="text-fg-brand hover:underline">Оплачиваемые учебные отпуска и дополнительные дни отдыха в связи с важными семейными событиями (регистрация брака, рождение ребенка, смерть близких родственников, достижение юбилейного возраста 50, 55 и 60 лет)</li>
        <li class="text-fg-brand hover:underline">Подарки детям на Новый год</li>
      </ul>
    </div>
  </div>
    <h2 id="accordion-card-heading-5" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-5" aria-expanded="false" aria-controls="accordion-card-body-5">
      <span class = "text-lg font-bold">Организация рабочего пространства и сервис</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-5" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-5">
    <div class="p-4 md:p-5">
        <p class="mb-2 text-body js-typograf">В первый день Вам предоставят доступ к сетевым ресурсам и необходимые канцелярские товары.</p>
      <p class="mb-2 text-body js-typograf">При возникновении технических вопросов (проблемы с компьютером, почтой или доступ к сетевым ресурсам) нужно обратиться в Общий центр обслуживания АО НК Казмунайгаз:</p>
      <ul class="ps-5 text-body list-disc">
        <li>Внутренний номер: 1444.</li>
        <li>С сотового телефона: 8-800-080-1444.</li>
        <li class="text-fg-brand hover:underline">Email: <a href="mailto:smskmge@kmg.kz">smskmge@kmg.kz</a> (кликни на Почту)</li>
        <li class="text-fg-brand hover:underline">Портал EKS: <a href="https://eks.kmge.kz/hr/">https://eks.kmge.kz/hr/</a></li>
      </ul>
    </div>
  </div>
      <h2 id="accordion-card-heading-6" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-6" aria-expanded="false" aria-controls="accordion-card-body-6">
      <span class = "text-lg font-bold">Корпоративные стандарты и этика</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-6" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-6">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Наш дресс-код: одет, опрятен, чертовски хорош!</p>
      <p class="mb-2 text-body js-typograf">Мы придерживаемся стиля «Business Casual», который сочетает в себе профессионализм и удобство.
      Мы не гоняемся за строгими пиджаками и не требуем галстуков в радиусе 10 метров, но рабочий вид должен вызывать доверие.</p>
      <ul class="ps-5 text-body list-disc">
        <li>Аккуратный, чистый и собранный образ всегда работает лучше любых брендов.</li>
        <li>Обувь — закрытая, спокойных оттенков, потому что вы идете на совещание, а не на морской бриз.</li>
        <li>Ароматы — легкие, ненавязчивые. Пусть коллеги различают коды проектов, а не запах парфюма.</li>
        <li>Украшения и аксессуары — уместные и умеренные.</li>
        <li>По пятницам — приветствуются элементы национального стиля. Это красиво, уважительно и добавляет характера офису.</li>
      </ul>
    </div>
  </div>
</div>
</section>

<!-- <section>
        <div>
<iframe width="560" height="315" src="https://www.youtube.com/embed/MJ_3Xmb5J3g?si=wmRJ3zFve4iCxNtR" title="YouTube video player"
   frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
</sections> -->


<section 
  class="h-[75vh] bg-cover bg-center bg-no-repeat bg-fixed"
  style="background-image: url('{{ asset('images/bg-image-1.png') }}');">
</section>


<!-- accordion number 2  -->

<section id="corp_culture" class="min-h-screen  flex flex-col items-center justify-center bg-gray-200/75">

<div class= "flex flex-col items-center justify-center w-1/2 mb-15 pb-15">
<h2 class="text-3xl font-bold text-sky-700 mt-15">Корпоративная культура</h2>

<!-- <p class="text-body text-l text-slate-500 p-4 md:p-5">"Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
  sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation 
  ullamco laboris nisi ut 
  aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit 
  in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur 
  sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."
</p> -->
</div>

<div id="accordion-card" class = "w-1/2 pb-8">
  <h2 id="accordion-card-heading-7">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-7" aria-expanded="false" aria-controls="accordion-card-body-7">
      <span class = "text-lg font-bold">Деловое общение + глоссарий</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0 transition-transform duration-300 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-7" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-7">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Первое правило адаптации: не бойтесь спрашивать.
        Второе — не бойтесь шутить, если шутка дружелюбная.
        В КМГ Инжиниринг принято общаться уважительно, помогать коллегам и сохранять здравый смысл даже в моменты высокой активности.</p>
      <p class="text-body">Краткий глоссарий для новичка:</p>
        <ul class="ps-5 text-body list-none">
        <li class="text-fg-brand hover:underline"><b>ЕКС</b> – единая корпоративная сеть</li>
        <li class="text-fg-brand hover:underline"><b>1С</b> – программный продукт для автоматизации бухгалтерского учета и кадрового администрирования</li>
        <li class="text-fg-brand hover:underline"><b>СЭД/Директум</b>– система электронного документооборота «Directum RX»</li>
        <li class="text-fg-brand hover:underline"><b>OUTLOOK</b>– корпоративная почта</li>
        <li class="text-fg-brand hover:underline"><b>ЭБД ИСМ</b> – электронная база данных интегрированной системы менеджмента</li>
        <li class="text-fg-brand hover:underline"><b>ГД</b> – Генеральный директор</li>
        <li class="text-fg-brand hover:underline"><b>НС</b>– Наблюдательный совет</li>
        <li class="text-fg-brand hover:underline"><b>ДУЧР</b> – департамент управления человеческими ресурсами</li>
      </ul>
    </div>
  </div>
  <h2 id="accordion-card-heading-8" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-8" aria-expanded="false" aria-controls="accordion-card-body-8">
      <span class = "text-lg font-bold">Внешние коммуникации и конфиденциальность</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-8" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-8">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Компания уважает Ваше право на самовыражение, однако просит соблюдать правила при упоминании ТОО «КМГ Инжиниринг» в публичном поле:</p>
       <ul class="ps-5 text-body list-disc">
        <li class="text-fg-brand hover:underline">Избегайте публикации контента, который может негативно отразиться на репутации компании.</li>
        <li class="text-fg-brand hover:underline">Не вступайте в полемику по профессиональным вопросам от лица компании.</li>
        <li class="text-fg-brand hover:underline">Указывайте, что публикации в личном блоге являются Вашим частным мнением.</li>
      </ul>
    </div>
  </div>
  <h2 id="accordion-card-heading-9" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none [&[aria-expanded='true']]:shadow-none" data-accordion-target="#accordion-card-body-9" aria-expanded="false" aria-controls="accordion-card-body-9">
      <span class = "text-lg font-bold">Конфиденциальность</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-9" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-9">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Мы строго соблюдаем правила сохранения служебной и коммерческой тайны. Раскрытие данных третьим лицам без согласия недропользователей или собственников информации запрещено.</p>
    </div>
  </div>
    <h2 id="accordion-card-heading-10" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-10" aria-expanded="false" aria-controls="accordion-card-body-10">
      <span class = "text-lg font-bold">Жизнь в компании: традиции и досуг</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-10" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-10">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Мы отмечаем профессиональные и государственные праздники, юбилейные даты компании. 
Наурыз мейрамы, Новый год, День нефтяников, День геолога, День работников науки, День цифровизации и другие — это не просто даты, а события, где можно увидеть коллег в неформальной обстановке.</p>
      <p class="mb-2 text-body js-typograf">Посмотреть фото и видео с прошедших мероприятий можно по ссылке:</p>
      <p class="mb-2 text-body font-bold js-typograf">У нас активно развиваются сообщества по интересам:</p>
       <ul class="ps-5 text-body list-none">
        <li class="text-fg-brand "><b>Отцовский клуб </b> – мужское сообщество для личностного и профессионального развития.</li>
        <li class="text-fg-brand "><b>Women’s Space</b> – программа для женщин компании, которое направленно на реализацию ценностей гендерного равенства и развитие в STEM-компетенциях.</li>
        <li class="text-fg-brand "><b>Q-club</b> - спикинг клуб» по развитию казахского языка.</li>
        <li class="text-fg-brand"><b>OquLand</b>– книжный клуб.</li></h2>
        </ul>
    </div>
  </div>
    <h2 id="accordion-card-heading-11" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-11" aria-expanded="false" aria-controls="accordion-card-body-11">
      <span class = "text-lg font-bold">Поздравления сотрудников</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-11" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-11">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Мы радостью поздравляем с днем рождения работников, каджое утро нам ЕКС извещает о таких днях, и каждый работник может оставить свои пожелания инменнинику.  
      Юбилейные даты (50, 55, 60 лет) отмечаются в торжественной обстановке с вручением поздравительного адреса от Генерального директора.</p>
    </div>
  </div>
</div>
</section>





<section 
  class="h-[75vh] bg-cover bg-center bg-no-repeat bg-fixed"
  style="background-image: url('{{ asset('images/bg-image-2.png') }}');">
</section>


<section id="information" class="min-h-screen  flex flex-col items-center justify-center bg-neutral-50">

<div class= "flex flex-col items-center justify-center w-1/2 mb-15 pb-15">
<h2 class="text-3xl font-bold text-sky-700 mt-15">Информация о ресурсах и инструментах</h2>

<!-- <p class="text-body text-l text-slate-500 p-4 md:p-5">"Lorem ipsum dolor sit amet, consectetur adipiscing elit, 
  sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation 
  ullamco laboris nisi ut 
  aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit 
  in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur 
  sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum."
</p> -->
</div>

<div id="accordion-card" class = "w-1/2 pb-8">
  <h2 id="accordion-card-heading-12">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-12" aria-expanded="false" aria-controls="accordion-card-body-12">
      <span class = "text-lg font-bold">Платформа ЕКС</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0 transition-transform duration-300 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-12" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-12">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Ваш основной коммуникационный инструмент. Здесь Вы найдете ленту новостей, базу знаний, контакты любого коллеги и корпоративный чат. Рекомендуем посмотреть ознакомительное видео по ссылке: (Видео Старшинаевой НУЖНА ССЫЛКА)</p>
       <p class="mb-2 text-body js-typograf">Там же можно общаться с любым сотрудником по видеозвонку и через личные сообщения используя «Чат». Также на платформе можно посмотреть профиль любого коллеги и его контакты, почту, мобильный телефон, рабочий телефон, должность. </p>
    </div>
  </div>
  <h2 id="accordion-card-heading-13" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-13" aria-expanded="false" aria-controls="accordion-card-body-13">
      <span class = "text-lg font-bold">Связь и оргтехника</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-13" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-13">
    <div class="p-4 md:p-5">
       <ul class="ps-5 text-body list-disc">
        <li class="text-fg-brand"><b>Телефон:</b> для набора внешнего (городского) номера необходимо сначала набрать «9».</li>
        <li class="text-fg-brand"><b>Почта:</b>контакты доступны в Microsoft Outlook и на портале ЕКС. Большинство адресов формируются по принципу: первая буква имени + фамилия.</li>
        <li class="text-fg-brand"><b>Печать:</b>Ваш персональный компьютер по умолчанию подключен к ближайшему черно-белому принтеру. На каждом этаже также доступны цветные принтеры.</li>
      </ul>
    </div>
  </div>
  <h2 id="accordion-card-heading-14" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none [&[aria-expanded='true']]:shadow-none" data-accordion-target="#accordion-card-body-14" aria-expanded="false" aria-controls="accordion-card-body-14">
      <span class = "text-lg font-bold">Библиотека</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-14" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-14">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">В компании действует корпоративная библиотека «MunaiKitap». Фонд библиотеки включает печатные и электронные издания, отраслевые журналы, научные публикации и специализированные ресурсы по ключевым направлениям деятельности компании. Также доступны оцифрованные архивные материалы
         филиалов КМГИ и научные базы данных. Для удобства пользователей разработано мобильное приложение. Постепенно мы пополняем нашу библиотеку.
          Если считаешь, что какая-то книга достойна места на книжной полке, учавствуй в книжных акциях «Подари библиотеке книгу» и «Bookcrossing». Для
           любителей чтения действует книжный клуб «OquLand».</p>
    </div>
  </div>
    <h2 id="accordion-card-heading-15" class="mt-4">
    <button type="button" class="flex items-center justify-between w-full p-5 font-medium rtl:text-right text-body rounded-xl shadow-xs border border-default hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none" data-accordion-target="#accordion-card-body-15" aria-expanded="false" aria-controls="accordion-card-body-15">
      <span class = "text-lg font-bold">Парковка и Доступ</span>
      <svg data-accordion-icon class="w-5 h-5 rotate-180 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7"/></svg>
    </button>
  </h2>
  <div id="accordion-card-body-15" class="border border-t-0 border-b-0 border-default rounded-none max-h-0 overflow-hidden transition-all duration-700" aria-labelledby="accordion-card-heading-15">
    <div class="p-4 md:p-5">
      <p class="mb-2 text-body js-typograf">Доступ в здание осуществляется по индивидуальным пропускам. По вопросам предоставления парковочных мест на территории компании необходимо обращаться в Департамент административного обеспечения.</p>
    </div>
  </div>
</section>

<section id = "first_day" class="max-w-4xl mx-auto py-16 px-6 space-y-10 flex flex-col justify-center items-center">

  <h1 class="text-3xl font-semibold text-sky-700">
    Ваш первый рабочий день
  </h1>

  <!-- Card -->
  <div class="bg-white shadow-sm rounded-xl p-6 border border-gray-100">
    <p class="text-gray-700 leading-relaxed js-typograf">
            В первый день руководитель познакомит вас с командой, покажет офис и поможет разобраться в документах и системах.
        Важно пройти вводный инструктаж, обсудить задачи на испытательный срок и понять, что ожидается от вашей роли.
        Не переживайте — никто не ждет, что вы сразу все узнаешь. Вопросы — это ваш лучший инструмент в первые дни.

    </p>
  </div>

  <!-- Mandatory Block -->
  <div class="bg-blue-50 border-l-4 border-sky-600 rounded-xl p-6 flex flex-col justify-center items-center">
    <p class="text-gray-900 mb-3 font-bold">
     Ваши обязательные шаги:
    </p>
       <ul class="ps-5 text-body list-disc">
        <li class="text-fg-brand ">Пройти вводный инструктаж (видео ниже)</li>
        <li class="text-fg-brand ">Обсудить с руководителем задачи на испытательный срок и KPI на квартал.</li>
        <li class="text-fg-brand ">Ознакомиться с регламентом по делопроизводству и правилами управления документами.</li>
           <li class="text-fg-brand ">Изучить ВНД, которые направят в Директуме или на почту. И список</li>
      </ul>
    
  <iframe width="560" height="315" src="https://www.youtube.com/embed/MJ_3Xmb5J3g?si=wmRJ3zFve4iCxNtR" title="YouTube video player"
   frameborder="0"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
  </div>

</section>

<section class="h-[75vh] flex flex-col items-center">
<div class="max-w-2xl mx-auto px-6 py-4 text-center pt-16">

  <h1 class="text-3xl font-semibold text-sky-700 pb-8 ">
    Обратная связь
  </h1>

    <p class="text-2xl md:text-2xl font-semibold text-gray-900 leading-relaxed italic js-typograf">
Спасибо, что ознакомились с Welcome book! 
Нам важно Ваше мнение: Вы можете предложить новые разделы или дополнения через Департамент управления человеческими ресурсами (HR), чтобы сделать адаптацию новых коллег еще эффективнее.
Мы верим: комфортная адаптация начинается с уважения, чувства юмора и готовности строить общее будущее.
    </p>

<p class="mt-6 text-gray-700 leading-relaxed js-typograf">
    <b>И помните:</b>
В КМГ Инжиниринг ценят профессионализм, надежность и легкий взгляд на серьезные вещи.
Мы умеем работать с цифрами, но не забываем, что за ними — люди.
</p>
</section>

<script>
  document.querySelectorAll('[data-accordion-target]').forEach(button => {
  button.addEventListener('click', function() {
    const target = document.querySelector(this.dataset.accordionTarget);
    const icon = this.querySelector('[data-accordion-icon]');

    const isExpanded = this.getAttribute('aria-expanded') === 'true';
    this.setAttribute('aria-expanded', !isExpanded);
    
    target.classList.toggle('max-h-0');
    target.classList.toggle('max-h-150');
    target.classList.toggle('rounded-b-xl');
    target.classList.toggle('border-b-1');
    icon.classList.toggle('rotate-180');
  });
});
</script>

@endsection
