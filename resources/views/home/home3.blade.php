@extends('layouts.app')

@section('content')
  <section class="relative min-h-screen overflow-hidden bg-[linear-gradient(90deg,#212659_0%,#0B80BE_100%)] text-white">
    <div class="mx-auto min-h-screen max-w-[1920px] px-[clamp(24px,4vw,80px)]">

      <div class="grid min-h-screen grid-cols-1 lg:grid-cols-[1.05fr_0.95fr]">

        {{-- Left --}}
        <div class="flex flex-col justify-center pt-28 pb-16 lg:pl-[clamp(20px,5vw,110px)]">

          <div class="mb-[clamp(28px,3vw,56px)] flex items-center gap-3 text-white/80">
            <img src="/icons/map.svg" class="h-[clamp(22px,1.6vw,34px)] w-[clamp(22px,1.6vw,34px)] text-sky-400">
            <span class="text-[clamp(16px,1.35vw,28px)] font-semibold leading-tight">
              Путеводитель сотрудника КМГ Инжиниринг
            </span>
          </div>

          <h1 class="max-w-[723px] text-[clamp(42px,5.2vw,96px)] font-bold leading-[0.95] tracking-[-0.02em]">
            Добро пожаловать
            <br>
            в КМГ Инжиниринг!
          </h1>

          <p class="mt-[clamp(20px,2vw,34px)] max-w-[674px] text-[clamp(18px,1.45vw,31px)] leading-[1.45] text-white/90">
            Вы успешно прошли все этапы отбора и стали частью команды инженеров, аналитиков и профессионалов своего дела.
          </p>

          <div class="mt-[clamp(28px,3vw,48px)]">
            <a href="#about"
              class="inline-flex min-h-[52px] items-center justify-center rounded-[10.5px] bg-sky-500 px-[18.9px] py-[14.7px] text-[clamp(16px,1.1vw,24px)] font-semibold text-white transition hover:bg-sky-400">
              Ознакомиться
            </a>
          </div>

          <div class="mt-[clamp(48px,6vw,110px)] flex items-center gap-4 text-white/60">
            <!-- icons -->
          </div>
        </div>

        {{-- Right --}}
        <div class="relative flex items-end justify-center lg:justify-end">
          <img src="/images/mascot-first-block.svg" alt="Сотрудник КМГ"
            class="w-[clamp(760px,30vw,580px)] h-auto lg:mr-[clamp(20px,5vw,120px)]">
        </div>
      </div>
    </div>
  </section>





  {{-- Content below --}}
  <section id="about" class="bg-gray-200/75 py-16 relative min-h-[150vh]">
    <div class="flex flex-col max-w-screen-2xl mx-auto px-6">
      <div class="mb-[clamp(28px,3vw,56px)] flex flex-col items-center gap-3 text-blue/80">
        <img src="/icons/braces.svg" class="h-[clamp(44px,5vw,88px)] w-[clamp(34px,4vw,68px)] text-sky-400">
        <div class="mx-auto w-[clamp(320px,48vw,925px)] px-6">
          <h2 class="prose text-center text-[clamp(28px,2.3vw,64px)] font-semibold leading-[1.15]  text-[#232C6B]">
            Мы рады, что сегодня нас стало
            <span class="text-[#2E7CC4]">на одного замечательного</span><br>
            человека больше.
          </h2>
        </div>
      </div>


      <div class="prose max-w-screen relative">
        {{-- Our Mission --}}
        <div class="min-h-[150px] p-6 rounded-lg mb-6 grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
          <!-- first part -->
          <div class="flex flex-col gap-10 bg-white rounded-xl p-10 col-span-4 lg:col-span-6">
            <div>
              <h3 class="text-3xl font-semibold text-sky-700 mb-3">О компании</h3>
              <p class="text-xl text-gray-700  js-typograf">
                В 2024 году КМГ Инжиниринг отметил 10 лет — возраст солидный, но мы все
                еще энергичны, любопытны и охотно пробуем новое. Мы гордимся тем,
                что у нас работают те, кто был у истоков компании, и те, кто только начинает
                свой путь. Опыт и свежий взгляд — наша лучшая комбинация.
              </p>
            </div>
            <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
              <div class="border border-sky-600 p-3 rounded-lg col-span-4 lg:col-span-6 flex flex-col gap-3">
                <img src="/icons/location.svg" class="h-[clamp(22px,1.6vw,34px)] w-[clamp(22px,1.6vw,34px)] text-sky-400">
                <span class="text-[clamp(16px,1.35vw,28px)] font-semibold leading-tight">
                  Головной Офис:
                </span>
                <p class="text-xl text-gray-700 js-typograf">г. Астана</p>
              </div>
              <div class="border border-sky-600 p-3 rounded-lg col-span-4 lg:col-span-6 flex flex-col gap-3">
                <img src="/icons/location.svg" class="h-[clamp(22px,1.6vw,34px)] w-[clamp(22px,1.6vw,34px)] text-sky-400">
                <span class="text-[clamp(16px,1.35vw,28px)] font-semibold leading-tight">
                  Филлиалы:
                </span>
                <p class="text-xl text-gray-700 js-typograf">г. Актау и Атырау</p>
              </div>
            </div>

            <div>
              <p class="text-xl text-gray-700 js-typograf">В общем, если хотите быть ближе к морю - варианты есть</p>
            </div>
          </div>

          <!-- second part -->
          <div class="grid gap-5 col-span-4 lg:col-span-6 auto-rows-fr">
            <div class="bg-white rounded-xl p-10 grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12 h-full">
              <div class="col-span-4 lg:col-span-8">
                <h3 class="text-3xl font-semibold text-sky-700 mb-3">Миссия</h3>
                <p class="text-xl text-gray-700 js-typograf">
                  Обеспечение передового научно-технического и инжинирингового развития разведки
                  и разработки месторождений, а также цифровизации АО НК «КазМунайГаз»
                </p>
              </div>
              <div class="col-span-4 flex justify-center items-center">
                <img src="/icons/mission.svg" class="h-[clamp(22px,6.5vw,150px)] w-[clamp(22px,6.5vw,150px)]">
              </div>
            </div>

            <div class="bg-white rounded-xl p-10 grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12 h-full">
              <div class="col-span-4 lg:col-span-8">
                <h3 class="text-3xl font-semibold text-sky-700 mb-3">Видение</h3>
                <p class="text-xl text-gray-700 js-typograf">
                  Ведущий научно-технический центр
                  АО НК «КазМунайГаз», предоставляющий услуги на уровне мировых стандартов
                </p>
              </div>
              <div class="col-span-4 flex justify-center items-center">
                <img src="/icons/vision.svg" class="h-[clamp(22px,7vw,150px)] w-[clamp(22px,7vw,150px)]">
              </div>
            </div>
          </div>

        </div>


        <div class="max-w-5xl mx-auto px-6 pt-10">
          <h2 class="text-4xl flex justify-center items-center font-semibold text-sky-700 mb-6 tracking-wide">
            Топ-менеджмент</h2>
        </div>

        <!-- Component: Carousel with indicators outside -->
        <div class="relative w-full max-w-[1600px] 2xl:max-w-[1800px] mx-auto p-5">
          <div class="overflow-hidden" data-glide-el="track">
            <ul
              class="relative w-full overflow-hidden p-0 whitespace-no-wrap  flex flex-no-wrap gap-3 [backface-visibility: hidden] [transform-style: preserve-3d] [touch-action: pan-Y] [will-change: transform]">
              <li class="shrink-0 w-[276px]">
                <!-- Slides -->
                <div class="bg-white rounded-[12.53px] border border-gray-200 p-3 h-[481px] flex flex-col">
                  <figure class="pt-3">
                    <img src="/images/Khairetdinov_Rinat.jpg" alt="Хайретдинов Ренат Геннадьевич"
                      class="w-full rounded-[18px] object-cover" />
                  </figure>

                  <div class="pb-6 pt-4 px-4 text-center">
                    <h2 class="text-base text-[#1E71B7] xl:text-xl 2xl:text-2xl font-semibold">
                      Хайретдинов Ренат
                      Геннадьевич
                    </h2>

                    <p class="pt-3 text-sm leading-tight text-slate-900">
                      Зам. ген. директора<br />
                      по экономике<br />
                      и корпоративному управлению<br />
                      ТОО “КМГ Инжиниринг”
                    </p>
                  </div>
              </li>
              <li class="shrink-0 w-[276px]">
                <!-- Slides -->
                <div class="bg-white rounded-[12.53px] border border-gray-200 p-3 h-[481px] flex flex-col">
                  <figure class="pt-3">
                    <img src="/images/Mardanov_Altynbek.jpg" alt="Хайретдинов Ренат Геннадьевич"
                      class="w-full rounded-[18px] object-cover" />
                  </figure>

                  <div class="pb-6 pt-4 px-4 text-center">
                    <h2 class="text-base text-[#1E71B7] xl:text-xl 2xl:text-2xl font-semibold">
                      Марданов Алтынбек
                      Сүлейменұлы
                    </h2>

                    <p class="pt-3 text-sm leading-tight text-slate-900">
                     Директор филиала
                    ТОО “КМГ Инжиниринг”
                    </p>
                  </div>
              </li>
              <li class="shrink-0 w-[276px]">
                <!-- Slides -->
                <div class="bg-white rounded-[12.53px] border border-gray-200 p-3 h-[481px] flex flex-col">
                  <figure class="pt-3">
                    <img src="/images/Uteev_Rakhim.jpg" alt="Хайретдинов Ренат Геннадьевич"
                      class="w-full rounded-[18px] object-cover" />
                  </figure>

                  <div class="pb-6 pt-4 px-4 text-center">
                    <h2 class="text-base text-[#1E71B7] xl:text-xl 2xl:text-2xl font-semibold">
                      Утеев Рахим
                      Нагангалиулы
                    </h2>

                    <p class="pt-3 text-sm leading-tight text-slate-900">
                      Генеральный директор
                        (председатель Правления)
                        ТОО “КМГ Инжиниринг”
                    </p>
                  </div>
              </li>
              <li class="shrink-0 w-[276px]">
                <!-- Slides -->
                <div class="bg-white rounded-[12.53px] border border-gray-200 p-3 h-[481px] flex flex-col">
                  <figure class="pt-3">
                    <img src="/images/Mustafaev_Murat.jpg" alt="Хайретдинов Ренат Геннадьевич"
                      class="w-full rounded-[18px] object-cover" />
                  </figure>

                  <div class="pb-6 pt-4 px-4 text-center">
                    <h2 class="text-base text-[#1E71B7] xl:text-xl 2xl:text-2xl font-semibold">
                      Мустафаев Мурат Кенесбаевич
                    </h2>

                    <p class="pt-3 text-sm leading-tight text-slate-900">
                    Первый заместитель
                    генерального директора
                    по производству
                    ТОО “КМГ Инжиниринг”
                    </p>
                  </div>
              </li>
              <li class="shrink-0 w-[276px]">
                <!-- Slides -->
                <div class="bg-white rounded-[12.53px] border border-gray-200 p-3 h-[481px] flex flex-col">
                  <figure class="pt-3">
                    <img src="/images/Imanbayev_Bakyt.jpg" alt="Хайретдинов Ренат Геннадьевич"
                      class="w-full rounded-[18px] object-cover" />
                  </figure>

                  <div class="pb-6 pt-4 px-4 text-center">
                    <h2 class="text-base text-[#1E71B7] xl:text-xl 2xl:text-2xl font-semibold">
                      Иманбаев Бакыт
                      Алтаевич
                    </h2>

                    <p class="pt-3 text-sm leading-tight text-slate-900">
                        Директор филиала
                    ТОО “КМГ Инжиниринг”
                    “КазНИПИмунайгаз” 
                    </p>
                  </div>
              </li>
            </ul>
          </div>

  </section>


  <section class="min-h-[60vh] flex flex-col items-center justify-center p-10 bg-white">


    <div class="max-w-5xl mx-auto pt-10">
      <h2 class="text-4xl flex justify-center items-center font-semibold text-sky-700 mb-6 tracking-wide">Организационная
        структура</h2>
    </div>


    <div class="flex flex-col items-center justify-center ">

      <div>
        <p class="text-xl text-gray-700 js-typograf p-10">
          Деятельность «КМГ Инжиниринг» охватывает ключевые функциональные блоки нефтегазовой отрасли:
        </p>
      </div>

      <div class="grid grid-cols-3 gap-4 max-w-5xl max-h-5xl w-full">
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Геологоразведка, разработка нефтегазовых месторождений</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Добыча нефти и газа</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Крупные нефтегазовые проекты</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Развитие производственной системы</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Информационные технологии</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Низкоуглеродные технологии</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Нефтепереработка и нефтегазохимия</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Оценка инвестиционных проектов</div>
        <div class="bg-gray-200/75 text-base font-semibold rounded-xl p-4 flex items-center justify-center text-center">
          Административный персонал</div>
      </div>

      <div>
        <p class="text-xl text-gray-700 js-typograf p-10">
          Подробная схема организационной структуры с указанием руководителей доступна по ссылке:
        </p>
      </div>

    </div>

  </section>



  <section id="important" class="min-h-[65vh] py-10 flex flex-col items-center justify-start bg-gray-200/75">

<div class="flex flex-col items-center justify-center w-1/2 mt-8 mb-8">
  <h2 class="text-3xl font-bold text-sky-700">Важное о компании</h2>
</div>

    <div id="accordion-card" class="w-2/3 pb-10">
      <h2 id="accordion-card-heading-1" class="m-0">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-1" aria-expanded="true" aria-controls="accordion-card-body-1">
          <span class="flex items-center gap-2 text-xl font-semibold text-[#1E71B7]">
            <img src="/icons/work-hour.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Рабочий график
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-1" class="bg-white px-5 rounded-t-none overflow-hidden transition-all duration-700 max-h-0"
        aria-labelledby="accordion-card-heading-1">
        <div class="grid grid-cols-12 gap-6 pb-8">

          <!-- Left text column -->
          <div class="col-span-7">
            <p class="mb-4 text-gray-700 text-lg js-typograf">
              Наш график работы – это квест на выживание: нужно пройти уровень «Ранний подъём» и успеть включить свой
              компьютер в
              <span class="text-sky-600 font-semibold">8.00 утра</span> и выключить
              <span class="text-sky-600 font-semibold underline">не раньше 17.30.</span>
            </p>
            <div class="flex items-start gap-3">
              <img src="/icons/lunch.svg" class="h-auto w-[clamp(22px,5vw,40px)]">
              <p class="text-gray-700 text-lg js-typograf">
                Тебя ожидает приз — перерыв на обед
                <span class="text-sky-600 font-semibold"><br>с 12:00 до 13:30 часов.</span>
              </p>
            </div>
          </div>

          <!-- Right HR card -->
          <div class="col-span-5 flex items-end rounded-xl overflow-hidden bg-gray-200/75 min-h-[130px]">
            <img src="/icons/HR.svg" class="self-end h-auto w-35 object-contain flex-shrink-0">
            <div class="flex-1 text-sm font-bold text-center py-4 pr-3 mb-4 uppercase leading-snug">
              Внимание!!!<br>
              HR следит за тобой!<br>
              НО ПРИ ЖЕЛАНИИ ТЫ МОЖЕШЬ РАБОТАТЬ 24/7
            </div>
          </div>

        </div>
      </div>

      <h2 id="accordion-card-heading-2" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-2" aria-expanded="true" aria-controls="accordion-card-body-2">
          <span class="flex items-center gap-2 text-xl font-semibold text-[#1E71B7]">
            <img src="/icons/tenge.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Премии и дополнительные выплаты
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-2" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-2">
        <div class="px-5 pb-8">

          <p class="text-gray-700 text-base mb-4">Сразу к приятному - помимо оклада у нас есть ещё много всего
            интересного.</p>

          <!-- 4-column bonus grid -->
          <div class="grid grid-cols-4 gap-3 mb-4">

            <!-- Col 1: two stacked cards -->
            <div class="flex flex-col gap-3 h-full">
              <div class="border border-sky-200 rounded-xl p-4 text-lg text-gray-700 flex-1 ">
                Квартальная премия<br>до <span class="text-sky-600 font-semibold">1 оклада</span>
              </div>
              <div class="border border-sky-200 rounded-xl p-4 text-lg text-gray-700 flex-1 ">
                Годовая премия до<br><span class="text-sky-600 font-semibold">2 окладов</span>
              </div>
            </div>

            <!-- Col 2 -->
            <div class="border border-sky-200 rounded-xl p-4 text-sm text-gray-700">
              <p class="block mb-2 text-lg font-semibold text-gray-800">Доплаты за развитие коллег</p>
              <ul class="mb-3 space-y-1 list-disc ml-3">
                <li>внутреннее тренерство</li>
                <li>наставничество</li>
              </ul>
              <span class="text-sky-600 text-lg font-semibold">до 30% от оклада</span>
            </div>

            <!-- Col 3 -->
            <div class="border border-sky-200 rounded-xl p-4 text-sm text-gray-700">
              <p class="block mb-3 text-lg font-semibold text-gray-800">Надбавки за научную степень</p>
              <div class="flex gap-4 mb-3">
                <div>
                  <div class="text-xs text-gray-500 mb-1">Кандидат наук</div>
                  <div class="text-sky-600 font-bold text-2xl">+15%</div>
                </div>
                <div>
                  <div class="text-xs text-gray-500 mb-1">Доктор наук / PhD</div>
                  <div class="text-sky-600 font-bold text-2xl">+20%</div>
                </div>
              </div>
              <div class="bg-amber-100 rounded-lg px-3 py-2 text-xs text-gray-700 flex items-center gap-2">
                <img src="/icons/bonus.svg" class="h-[clamp(22px,1.6vw,34px)] w-[clamp(22px,1.6vw,34px)] text-sky-400">
                Бонус за научную публикацию
              </div>
            </div>

            <!-- Col 4 -->
            <div class="border border-sky-200 rounded-xl p-4 text-sm text-gray-700">
              <p class="block mb-2 text-lg font-semibold text-gray-800">Праздничные выплаты</p>
              <ul class="mb-3 space-y-1 list-disc ml-3 ">
                <li>День работников нефтяной отрасли</li>
                <li>День независимости</li>
              </ul>
              <span class="text-sky-600 text-xl font-semibold">по 5 МРМЗП</span>
            </div>

          </div>

          <!-- Orange vacation banner -->
          <div
            class="bg-[linear-gradient(273deg,_#F88B2C_1.73%,_#FFE074_70.84%)] rounded-xl p-5 flex items-center justify-between gap-4 mb-4">
            <p class="text-gray-800 text-lg leading-relaxed">
              Материальная помощь к отпуску в размере <span class="text-sky-700 font-semibold">2 оклада</span> - чтобы
              твой отпуск был отпуском,
              а не квестом «как протянуть на одну зарплату».
            </p>
            <img src="/icons/palm.svg" class="h-[clamp(22px,7vw,300px)] w-[clamp(22px,7vw,300px)]">
          </div>

          <!-- Footer text -->
          <p class="text-gray-700 text-lg mb-3 js-typograf">
            Если ты пришёл из группы компаний <strong>АО НК «КазМунайГаз»</strong> или <strong>сектора аутстаффинга
              компании</strong> - поздравляем!
            Материальная помощь к отпуску станет доступна уже через 6 месяцев. У остальных работников - через 12 месяцев.
          </p>

          <p class="text-sky-600 font-semibold text-lg mb-3 uppercase">
            НЕМНОГО ТЕРПЕНИЯ - И ЧЕМОДАН, А ВМЕСТЕ С НИМ И УЛЫБКА, СТАНУТ ЕЩЁ ШИРЕ!
          </p>

          <p class="text-gray-700 text-lg">
            Зарплата приходит вовремя не позже первой декады следующего месяца. Все работники следят за календарём.
          </p>

        </div>
      </div>

      <h2 id="accordion-card-heading-3" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-3" aria-expanded="true" aria-controls="accordion-card-body-3">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/health.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Здоровье и поддержка
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-3" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-3">
        <div class="px-5 pb-8">

          <!-- 4-column bonus grid -->
          <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
            <div class="col-span-4 lg:col-span-9">
              <p class="text-gray-700 text-base mb-4 js-typograf">Мы не можем запретить тебе болеть, но можем сделать так, чтобы
                лечение было проще.
                Поэтому у тебя и на членов твоей семьи будет <strong>медицинская страховка.</strong></p>
              <p class="text-gray-700 text-base mb-4 js-typograf">Также, в офисе на <strong>10-этаже, каб. 1002</strong>
                работает медицинский пункт, где тебе окажет необходимую помощь.</p>
            </div>
            <div class="col-span-4 lg:col-span-3">
              <div class="flex border border-red-400 rounded-xl border-2 p-3">
                <img src="/icons/red-cross.svg" class="mt-2 h-[clamp(22px,4vw,300px)] w-[clamp(22px,4vw,300px)]">
                <p class="text-gray-700 text-center mt-3 font-semibold text-base mb-4">Береги себя и своих близких</p>
              </div>
            </div>
          </div>

          <!-- Orange vacation banner -->
          <div
            class="border border-yellow-400 border-2 border-dashed rounded-xl p-5 flex items-center justify-between gap-4 mb-4">
            <img src="/icons/yellow-point.svg" class="h-[clamp(22px,4vw,300px)] w-[clamp(22px,4vw,300px)]">
            <p class="text-gray-800 text-base font-semibold leading-relaxed js-typograf">
              Если ты заболел обязательно предупреди своего руководителя,
              табельщика и HR, открой больничный лист. В первый рабочий день после болезни не забудь сдать больничный лист
              в HR.
            </p>
          </div>

          <!-- Footer text -->
          <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
            <div class="col-span-4 lg:col-span-8">
              <p class="text-gray-700 text-lg mb-3 js-typograf">
                Мы за движение, здоровье и хорошее настроение.
                Поэтому - фитнес есть. Пользуйся! Компания возместит тебе 220 тыс в год при условии наличия договора и
                чека.
              </p>
              <p class="text-gray-700 text-lg">
                У нас еще много чего есть, тебе крупно повезло:
              </p>
              <ul class="mb-3 space-y-1 list-disc ml-3 js-typograf">
                <li>Выплаты при рождении ребенка (1 оклад, не более 200 МРП)</li>
                <li>Материальная помощь в сложных жизненных ситуациях (100 МРП).</li>
                <li>Выплаты при получении наград.</li>
                <li>Оплачиваемые учебные отпуска и дополнительные дни отдыха в связи с важными семейными
                  событиями (регистрация брака, рождение ребенка, смерть близких родственников, достижение юбилейного
                  возраста 50, 55 и 60 лет)</li>
                <li>Подарки детям на Новый год</li>
              </ul>

            </div>
            <div class="col-span-4 lg:col-span-4 flex">
              <img src="/icons/sport-girl.svg" class="pl-3 mt-2 h-[clamp(22px,18vw,300px)] w-[clamp(22px,18vw,300px)]">
              <img src="/icons/sport-guy.svg" class="h-[clamp(22px,18vw,300px)] w-[clamp(22px,18vw,300px)]">
            </div>
          </div>
        </div>
      </div>

      <h2 id="accordion-card-heading-4" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-4" aria-expanded="true" aria-controls="accordion-card-body-4">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/work-place.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Рабочее место
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-4" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-4">
        <div class="px-5 pb-8">

          <p class="text-gray-800 text-base leading-relaxed js-typograf">
            В первый рабочий день будет предоставлен доступ к необходимым <strong>инфо-ресурсам</strong>, также проведена
            <strong>регистрация </strong> в качестве
            Пользователя сетевых ресурсов. Кроме того, у себя на столе ты найдешь необходимые канцелярские товары.
          </p>

          <p class="mt-5 text-gray-800 text-base leading-relaxed">
            Дополнительные канцелярские товары заказываются <strong>в департаменте административного обеспечения.</strong>
          </p>
        </div>
      </div>

      <h2 id="accordion-card-heading-5" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-5" aria-expanded="true" aria-controls="accordion-card-body-5">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/settings.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Сервис
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-5" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-5">
        <div class="px-5 pb-8">
          <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
            <div class="col-span-5 lg:col-span-7">
              <p class="text-gray-800 text-base leading-relaxed js-typograf">
                При возникновении технических вопросов (проблемы
                с компьютером, почтой или доступ к сетевым ресурсам) нужно обратиться в Общий центр обслуживания АО НК
                Казмунайгаз:
              </p>

            </div>

            <div class="col-span-3 lg:col-span-5">
              <div class="border-2 border-sky-700 rounded-xl p-5 pr-3 grid grid-cols-2 gap-x-4 gap-y-3">

                <div class="flex items-center gap-2">
                  <img src="/icons/phone.svg" class="w-5 h-5 flex-shrink-0">
                  <span class="text-sm font-semibold text-sky-700">1444</span>
                </div>

                <div class="flex items-center gap-2">
                  <img src="/icons/email.svg" class="w-5 h-5 flex-shrink-0">
                  <span class="text-sm font-semibold text-sky-700">smskmge@kmg.kz</span>
                </div>

                <div class="flex items-center gap-2">
                  <img src="/icons/phone.svg" class="w-5 h-5 flex-shrink-0">
                  <span class="text-sm font-semibold text-sky-700">8-800-080-1444</span>
                </div>

                <div class="flex items-center gap-2">
                  <img src="/icons/web.svg" class="w-5 h-5 flex-shrink-0">
                  <span class="text-sm font-semibold text-sky-700">https://eks.kmge.kz/hr/</span>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <h2 id="accordion-card-heading-6" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-6" aria-expanded="true" aria-controls="accordion-card-body-6">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/dress-code.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Дресс код
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-6" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-6">
        <div class="px-5 pb-8">

          <p class="text-gray-800 text-base  leading-relaxed">
            Наш дресс-код: одет, опрятен, чертовски хорош!
          </p>

          <p class="mt-5 text-gray-800 text-base  leading-relaxed">
            Мы придерживаемся стиля <strong>«Business Casual»</strong>, который сочетает в себе профессионализм и
            удобство.
          </p>

          <p class="mt-5 text-gray-800 text-base leading-relaxed">
            Мы не гоняемся за строгими пиджаками и не требуем галстуков в радиусе 10 метров, но рабочий вид должен
            вызывать доверие.
          </p>

          <ul class="mb-3 space-y-1 list-disc ml-3 js-typograf">
            <li>Аккуратный, чистый и собранный образ всегда работает лучше любых брендов.</li>
            <li>Обувь - закрытая, спокойных оттенков, потому что вы идете на совещание, а не на морской бриз..</li>
            <li>Ароматы - легкие, ненавязчивые. Пусть коллеги различают коды проектов, а не запах парфюма.</li>
            <li>Украшения и аксессуары - уместные и умеренные.</li>
            <li>По пятницам - приветствуются элементы национального стиля. Это красиво, уважительно и добавляет характера
              офису.</li>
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

<!-- 
  <section class="h-[50vh] bg-cover bg-center bg-no-repeat bg-fixed"
    style="background-image: url('{{ asset('images/bg-image-1.png') }}');">
  </section> -->


  <!-- accordion number 2  -->

  <section id="corp_culture" class="min-h-[60vh] py-10 flex flex-col items-center justify-start bg-gray-200/75">

<div class="flex flex-col items-center justify-center w-1/2 mt-8 mb-8">
  <h2 class="text-3xl font-bold text-sky-700">Корпоративная культура</h2>
</div>

    <div id="accordion-card" class="w-2/3 pb-3">

      <h2 id="accordion-card-heading-7" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-7" aria-expanded="true" aria-controls="accordion-card-body-7">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/community.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Обращение к коллегам
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-7" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-7">
        <div class="px-5 pb-8">
          <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
            <div class="col-span-4 lg:col-span-7">
              <p class="text-gray-800 pb-3 text-base  leading-relaxed js-typograf">
              Не нужно стесняться спрашивать и обращаться за помощью к коллегам.
Не перерживайте, первые три дня никто ничего не понимает – это традиция.
              </p>

              <div class="border border-sky-600 border-2 rounded-xl p-3">
                <p class="text-gray-800 text-base  leading-relaxed">
                  Наш дресс-код: одет, опрятен, чертовски хорош!
                </p>
                <ul class="mb-3 space-y-1 ml-3 js-typograf">
                  <li><strong>ЕКС</strong> – единая корпоративная сеть</li>
                  <li><strong>1С</strong> – программный продукт для автоматизации бухгалтерского учета
                    и кадрового администрирования.</li>
                  <li><strong>СЭД/Директум</strong> – система электронного документооборота "Directum RX"</li>
                  <li><strong>OUTLOOK</strong> – корпоративная почта</li>
                  <li><strong>ЭБД ИСМ</strong> – электронная база данных интегрированной системы менеджмента</li>
                  <li><strong>ГД</strong>– генеральный директор</li>
                  <li><strong>НС</strong> – наблюдательный совет</li>
                  <li><strong>ДУЧР</strong> – департамент управления человеческими ресурсами</li> Это красиво, уважительно и добавляет
                  характера офису.</li>
                </ul>
              </div>

              <p class="mt-5 text-gray-800 text-base leading-relaxed js-typograf">
                Лучший способ что-то выяснить – подойти и спросить у коллеги.
                Мы уважительно относимся друг к другу, поэтому разговариваем вежливо. Не разговариваем громко, чтобы не
                мешать другу.
              </p>
            </div>

            <div class="col-span-4 lg:col-span-5 flex justify-center items-center p-8">
              <img src="/icons/handshake.svg" class="h-auto w-[clamp(22px,20vw,500px)] relative z-10 scale-130">
            </div>

          </div>

        </div>
      </div>

      <h2 id="accordion-card-heading-8" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-8" aria-expanded="true" aria-controls="accordion-card-body-8">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/social-media.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Этикет в социальных сетях
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-8" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-8">
        <div class="px-5 pb-8">

          <p class="text-gray-800 text-base font-semibold leading-relaxed js-typograf">
            Компания уважает Ваше право на К, однако просит соблюдать правила при упоминании ТОО «КМГ Инжиниринг» в
            публичном поле:
          </p>

          <ul class="mb-3 space-y-1 ml-3 list-disc">
            <li>Избегайте публикации контента, который может негативно отразиться на репутации компании.</li>
            <li>Не вступайте в полемику по профессиональным вопросам от лица компании..</li>
            <li>Указывайте, что публикации в личном блоге являются Вашим частным мнением.</li> Это красиво, уважительно и
            добавляет характера офису.</li>
          </ul>
        </div>
      </div>


      <h2 id="accordion-card-heading-9" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-9" aria-expanded="true" aria-controls="accordion-card-body-9">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/corp-holidays.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Корпоративные праздники
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-9" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-9">
        <div class="px-5 pb-8 space-y-5">

          <p class="text-gray-800 text-base leading-relaxed js-typograf">
            Традиционно мы отмечаем Наурыз мейрамы, День Нефтяников, Новый год и юбилейные даты компании.
            Как мы празднуем можно посмотреть здесь.
          </p>

          <p class="text-gray-800 text-base font-semibold leading-relaxed">
            У нас активно развиваются сообщества по интересам:
          </p>

          <div class="grid grid-cols-4 gap-3 mb-4">
            <div class="border border-sky-600 rounded-xl p-4 text-sm text-gray-700 p-2">
              <p class="text-gray-800 text-base font-semibold leading-relaxed">
                Отцовский клуб
              </p>
              <p class="text-gray-800 text-base leading-relaxed js-typograf">
                Мужское сообщество
                для личностного
                и профессионального развития
              </p>
            </div>
            <div class="border border-sky-600 rounded-xl p-4 text-sm text-gray-700">
              <p class="text-gray-800 text-base font-semibold leading-relaxed">
                Women’s Space
              </p>
              <p class="text-gray-800 text-base  leading-relaxed">
                Программа для женщин компании по развитию STEM-компетенций
                и поддержке гендерного равенства
              </p>
            </div>
            <div class="border border-sky-600 rounded-xl p-4 text-sm text-gray-700">
              <p class="text-gray-800 text-base font-semibold leading-relaxed">
                Q-club
              </p>
              <p class="text-gray-800 text-base  leading-relaxed">
                «Спикинг клуб»
                по развитию казахского языка
              </p>
            </div>
            <div class="border border-sky-600 rounded-xl p-4 text-sm text-gray-700">
              <p class="text-gray-800 text-base font-semibold leading-relaxed">
                OquLand
              </p>
              <p class="text-gray-800 text-base  leading-relaxed">
                Книжный клуб
              </p>
            </div>

          </div>

          <div class="flex gap-2 pt-2 mt-5">
            <img src="/icons/bday.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            <p class="text-gray-800 text-base font-semibold leading-relaxed">
              Дни рождения
            </p>
          </div>

          <p class="text-gray-800 text-base  leading-relaxed js-typograf">
            Мы c радостью поздравляем с днем рождения работников, каджое утро нам ЕКС извещает о таких днях, и каждый
            работник может оставить свои пожелания именнинику. 
            Юбилейные даты (50, 55, 60 лет) отмечаются в торжественной обстановке с вручением поздравительного адреса от
            Генерального директора.
          </p>
        </div>
      </div>
    </div>
  </section>





  <!-- <section class="h-[75vh] bg-cover bg-center bg-no-repeat bg-fixed"
    style="background-image: url('{{ asset('images/bg-image-2.png') }}');">
  </section>
 -->

<section id="work-tools" class="min-h-[65vh] py-10 flex flex-col items-center justify-start bg-gray-200/75">
    <div class="flex flex-col items-center justify-center w-1/2 mt-8 mb-8">
      <h2 class="text-3xl font-bold text-sky-700">Информация о ресурсах и инструментах</h2>
    </div>

    <div id="accordion-card" class="w-2/3 pb-8">
      <h2 id="accordion-card-heading-10" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-10" aria-expanded="true" aria-controls="accordion-card-body-10">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/EKS.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Платформа ЕКС
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-10" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-10">
        <div class="px-5 pb-8 space-y-5">

          <p class="text-gray-800 text-base font-semibold leading-relaxed">
            Ваш основной коммуникационный инструмент.
          </p>

          <p class="text-gray-800 text-base font-semibold leading-relaxed">
            Здесь Вы найдете
          </p>

          <div class="grid grid-cols-4 gap-3 mb-4">
            <div class="bg-sky-100 rounded-xl p-4 flex justify-center items-center text-sm text-gray-700 p-2">
              <p class="text-sky-600 text-base font-semibold leading-relaxed">
                Ленту новостей
              </p>
            </div>
            <div class="bg-sky-100 rounded-xl p-4 flex justify-center items-center  text-sm text-gray-700">
              <p class="text-sky-600 text-base font-semibold leading-relaxed">
                База знаний
              </p>
            </div>
            <div class="bg-sky-100 rounded-xl p-4 flex justify-center items-center  text-sm text-gray-700">
              <p class="text-sky-600 text-base font-semibold leading-relaxed">
                Контакты коллеги
              </p>
            </div>
            <div class="bg-sky-100 rounded-xl p-4 flex justify-center items-center text-sm text-gray-700">
              <p class="text-sky-600 text-base font-semibold leading-relaxed">
                OquLand
              </p>
            </div>

          </div>


          <p class="text-gray-800 text-base  leading-relaxed js-typograf">
            Там же можно общаться с любым сотрудником по видеозвонку и через личные сообщения используя «Чат».
            Также на платформе можно посмотреть профиль любого коллеги и его контакты, почту, мобильный телефон, рабочий
            телефон, должность.
          </p>
        </div>
      </div>

      <h2 id="accordion-card-heading-11" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-11" aria-expanded="true" aria-controls="accordion-card-body-11">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/tech.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Связь и оргтехника
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-11" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-11">
        <div class="px-5 pb-8 space-y-5">
          <div class="flex flex-col gap-5">
            <div class="flex border border-sky-600 rounded-xl p-4 text-sm text-gray-700 gap-3">
              <img src="/icons/office-phone.svg" class="h-auto w-[clamp(22px,4vw,100px)]">
              <div class="flex flex-col gap-1">
                <p class="text-gray-800 text-base font-semibold leading-relaxed">
                  Телефон
                </p>
                <p class="text-gray-800 text-base  leading-relaxed">
                  Для набора внешнего (городского) номера необходимо сначала набрать «9»
                </p>
              </div>
            </div>

            <div class="flex border border-sky-600 rounded-xl p-4 text-sm text-gray-700 gap-3">
              <img src="/icons/outlook.svg" class="h-auto w-[clamp(22px,4vw,100px)]">
              <div class="flex flex-col gap-1">
                <p class="text-gray-800 text-base font-semibold leading-relaxed">
                  Почта
                </p>
                <p class="text-gray-800 text-base leading-relaxed">
                  Контакты доступны в Microsoft Outlook и на портале ЕКС. Большинство адресов формируются по принципу:
                  первая буква имени + фамилия
                </p>
              </div>
            </div>

            <div class="flex border border-sky-600 rounded-xl p-4 text-sm text-gray-700 gap-3">
              <img src="/icons/print.svg" class="h-auto w-[clamp(22px,4vw,100px)]">
              <div class="flex flex-col gap-1">
                <p class="text-gray-800 text-base font-semibold leading-relaxed">
                  Печать
                </p>
                <p class="text-gray-800 text-base leading-relaxed js-typograf">
                  Ваш персональный компьютер по умолчанию подключен к ближайшему черно-белому принтеру. На каждом этаже
                  также доступны цветные принтеры.
                </p>
              </div>
            </div>

          </div>

        </div>
      </div>

      <h2 id="accordion-card-heading-12" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-12" aria-expanded="true" aria-controls="accordion-card-body-12">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/book.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Библиотека
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-12" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-12">
        <div class="px-5 pb-8 space-y-5">
          <div class="grid grid-cols-4 gap-6 md:grid-cols-8 lg:grid-cols-12">
            <div class="col-span-4 md:col-span-5 lg:col-span-7 space-y-7">
              <p class="text-gray-800 text-base leading-relaxed">
                В компании действует корпоративная библиотека «MunaiKitap».
              </p>
              <p class="text-gray-800 text-base leading-relaxed js-typograf">
                Фонд библиотеки включает печатные и электронные издания, отраслевые журналы, научные публикации и
                специализированные ресурсы по ключевым направлениям деятельности компании. Также доступны оцифрованные
                архивные материалы филиалов КМГИ и научные базы данных.
                Для удобства пользователей разработано мобильное приложение. Постепенно мы пополняем нашу библиотеку.
              </p>

              <div
                class="border border-yellow-400 border-2 border-dashed rounded-xl p-5 flex items-center justify-between gap-4 mb-4">
                <img src="/icons/book-ex.svg" class="h-[clamp(22px,4vw,300px)] w-[clamp(22px,4vw,300px)]">
                <p class="text-gray-800 text-base font-semibold leading-relaxed js-typograf">
                  Если считаешь, что какая-то книга достойна места на книжной полке, учавствуй в книжных акциях «Подари
                  библиотеке книгу» и «Bookcrossing»
                </p>
              </div>
              <p class="text-gray-800 text-base  leading-relaxed">
                Для любителей чтения действует книжный клуб «OquLand».
              </p>

            </div>
            <div class="col-span-4 md:col-span-3 lg:col-span-5 flex justify-center items-center">
              <img src="/icons/munai-kitap.svg" class="h-auto w-[clamp(22px,15vw,300px)]">
            </div>
          </div>

        </div>
      </div>

      <h2 id="accordion-card-heading-13" class="mt-2">
        <button type="button"
          class="flex items-center justify-between bg-white w-full p-5 font-medium rtl:text-right text-body shadow-xs border-none hover:text-heading hover:bg-neutral-secondary-medium gap-3 [&[aria-expanded='true']]:rounded-b-none"
          data-accordion-target="#accordion-card-body-13" aria-expanded="true" aria-controls="accordion-card-body-13">
          <span class="flex items-center gap-2 text-xl font-semibold text-sky-700">
            <img src="/icons/parking.svg" class="h-[clamp(22px,2vw,40px)] w-[clamp(22px,2vw,40px)]">
            Парковка
          </span>
          <svg data-accordion-icon class="w-5 h-5 shrink-0 transition-transform duration-300" aria-hidden="true"
            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m5 15 7-7 7 7" />
          </svg>
        </button>
      </h2>

      <div id="accordion-card-body-13" class="bg-white overflow-hidden transition-all duration-500 max-h-0"
        aria-labelledby="accordion-card-heading-13">
        <div class="px-5 pb-8">
          <div class="flex gap-5 items-center">

            <!-- Image with border box -->
            <div class="relative flex-shrink-0">
              <div class="absolute inset-0"></div>
              <img src="/icons/car-big.svg" class="relative z-10 h-auto w-[clamp(100px,12vw,220px)] object-contain">
            </div>

            <!-- Text -->
            <div class="space-y-3">
              <p class="text-gray-800 text-base font-semibold leading-relaxed">
                Есть бесплатная парковка на территории компании, но за нее придется побороться в адмдепартаменте.
              </p>
              <p class="text-gray-800 text-base leading-relaxed">
                Большинство сотрудников паркуют машины на соседних улицах, например на Кунаева (под мостом).
              </p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

<section id="coffee" class="max-w-5xl mx-auto py-16 px-6 space-y-7 flex flex-col justify-center items-center">

    <div class="flex">
      <img src="/icons/coffee.svg" class="h-auto w-[clamp(40px,5vw,300px)]">
      <img src="/icons/coffee.svg" class="h-auto w-[clamp(40px,5vw,300px)]">
      <img src="/icons/coffee.svg" class="h-auto w-[clamp(40px,5vw,300px)]">
    </div>

    <h1 class="text-[3rem] leading-[3.75rem] font-semibold text-[#1E71B7] text-center">
      Кофе, плюшки и прочие радости
    </h1>

    <p class="text-gray-700 text-xl leading-relaxed js-typograf">
      Кофе-рум – место стратегических переговоров.
    </p>

    <p class="text-gray-700 text-xl leading-relaxed js-typograf">
      Самые важные решения в компании принимаются не в кабинете директора, в очереди к микроволновке.
    </p>

    <p class="text-gray-700 text-xl leading-relaxed js-typograf">
      В офисе на каждом этаже есть своя кухня-столовая.
    </p>

    <div class="grid grid-cols-3 gap-3 mb-4">
      <div class="bg-[#F9EAC7] flex justify-center items-center rounded-xl p-5 text-gray-700">
        <p class="text-gray-800 text-base font-semibold leading-relaxed">
          Она оборудована холодильником, микроволновками и кофе-машиной
        </p>
      </div>
      <div class="bg-[#F9EAC7] flex justify-center items-center rounded-xl p-5 text-gray-700">
        <p class="text-gray-800 text-base font-semibold leading-relaxed">
          Еду можно брать с собой и оставлять в холодильниках на кухне любого этажа компании.
        </p>
      </div>
      <div class="bg-[#F9EAC7] flex justify-center items-center rounded-xl p-5 text-gray-700">
        <p class="text-gray-800 text-base font-semibold leading-relaxed">
          Ты можешь пользоваться всей посудой, которая есть на кухне. Главное - вымыть ее после себя.
        </p>
      </div>
    </div>

    <p class="text-gray-700 text-xl leading-relaxed js-typograf">
      Мы старались сделать нашу кухню по настоящему домашней, и нам будет приятно,
      если ты будешь к ней бережно относиться и поддерживать чистоту. По пятницам нужно будет убрать свою еду из
      холодильника
    </p>

    <p class="text-gray-700 text-xl leading-relaxed js-typograf">
      На втором этаже есть платная столовая.
    </p>

  </section>

<section class="min-h-[60vh] flex flex-col items-center justify-center bg-gray-200/75">
  <div class="max-w-3xl mx-auto px-6 text-center">

    <!-- Quote marks -->
    <div class="text-[#232C6B] flex justify-center items-center text-8xl font-black leading-none mb-8">
       <img src="/icons/braces.svg" class="h-[clamp(44px,5vw,88px)] w-[clamp(34px,4vw,68px)] text-sky-400">
    </div>

    <!-- First line -->
    <p class="text-[#232C6B] text-2xl font-semibold mb-8">
      Спасибо, что прочел наш <span class="text-sky-500">welcome book!</span>
    </p>

    <!-- Main paragraph -->
    <p class="text-[#232C6B] text-2xl font-semibold leading-relaxed js-typograf">
      Нам важно твое мнение о ней. Помоги нам сделать ее лучше и полезнее
      для новых коллег. Ты можешь предложить новые разделы, ссылки
      или порекомендовать, что можно доработать или изменить в уже существующих.
      О своих предложениях <span class="text-sky-500">ты можешь сообщить HR :)</span>
    </p>

  </div>
</section>
  <script>
    document.querySelectorAll('[data-accordion-target]').forEach(button => {
      button.addEventListener('click', function () {
        const target = document.querySelector(this.dataset.accordionTarget);
        const icon = this.querySelector('[data-accordion-icon]');

        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);

        target.classList.toggle('max-h-0');
        target.classList.toggle('max-h-200');

        target.classList.toggle('border-b-0');
        icon.classList.toggle('rotate-180');

        this.classList.toggle('rounded-b-none');
      });
    });
  </script>


@endsection