<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
  <title>Committees - ICTS 2027</title>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-WSRWN3075V"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-WSRWN3075V');
    </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
        theme: {
            extend: {
                backgroundImage: {
                    gradientradial: 'radial-gradient(var(--tw-gradient-stops))',
                },
                colors: {
                    primary: '#3D2874',
                    secondary: '#E2FF56',
                    cyanest : '#4EF1E0',
                    darkest : '#090116'
                }
            },
            fontFamily: {
            sans: ['Poppins'],
            space: ['Space Grotesk']
            }
        },
    }
  </script>
  <link rel="icon" type="image/x-icon" href="favicon.ico">
</head>
<body>
    @include('partials.nav')

    <div class="bg-primary text-white relative -mt-12 px-5 lg:px-36 lg:py-4 z-0">
        <div class="flex items-center h-screen">
            <img
                class="hidden absolute left-0 sm:top-32 lg:block lg:top-16 lg:absolute"
                src="./assets/img/Asset 5 2.png"
                alt="ast1"
            />

            <img
                class="hidden fixed lg:block lg:absolute lg:right-0 lg:top-0"
                src="./assets/img/Asset 5 1.png"
                alt="ast2"
            />
            <div class="absolute inset-x-0 px-5 lg:inset-x-auto lg:mt-0 lg:px-0">
                <div class="flex flex-col space-y-8 mb-12 sm:w-2.5/3 lg:mb-8 lg:w-2/3">
                    <p class="font-space text-5xl lg:text-9xl font-bold">
                        THE — COMMITTEES
                    </p>
                    <p class="text-secondary font-medium text-3xl sm:text-4xl lg:text-3xl">
                        International Conference on Information and Communication Technology
                        and Systems (ICTS) 2027
                    </p>
                </div>
                <a href="#general">
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- General COMMITTEE --}}
        <div id="general" class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    General <span class="text-secondary text-4xl lg:text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <div class="my-8 space-y-8 lg:space-x-20 lg:space-y-0 lg:ml-6 lg:my-8 lg:flex lg:flex-row items-end">
                    <div class="text-center font-space text-base lg:text-4xl">
                        <img class="h-48 w-48 mx-auto lg:h-44 lg:w-44 rounded-full object-cover ring-8 ring-secondary" src="./assets/img/committee/general-chair-kelly-rossa-sungkono.jpg" alt="Portrait of Dr. Kelly Rossa Sungkono" width="600" height="600" loading="lazy" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Dr. Kelly Rossa Sungkono
                        </p>
                        <p class="lg:text-xl">
                            as <span class="font-bold">GENERAL CHAIR</span>
                        </p>
                    </div>
                    <div class="text-center font-space text-base lg:text-4xl">
                        <img class="h-48 w-48 mx-auto lg:h-44 lg:w-44 rounded-full object-cover ring-8 ring-secondary" src="./assets/img/committee/tpc-nurul-fajrin-ariyani.jpg" alt="Portrait of Nurul Fajrin Ariyani" width="600" height="600" loading="lazy" />
                        <br />
                        <p class="font-bold lg:text-xl">
                            Nurul Fajrin Ariyani, S.Kom., M.Sc.
                        </p>
                        <p class="lg:text-xl">
                            as <span class="font-bold">TECHNICAL PROGRAM COMMITTEE</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Scientific COMMITTEE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Scientific <span class="text-secondary text-4xl lg:text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Prof. Tohari Ahmad (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Eraclito de Souza Argolo (Universidade Federal do Rio Grande do Sul, Brazil)</li>
                    <li>Prof. Akira Asano (Kansai University, Japan)</li>
                    <li>Prof. Gamantyo Hendrantoro (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Annappa B (National Institute of Technology Karnataka Surathkal, India)</li>
                    <li>Dr. Ahmad Hoirul Basori (King Abdulaziz University, Saudi Arabia)</li>
                    <li>Prof. Rodrigo Campos Bortoletto (Federal University of the ABC, Brazil)</li>
                    <li>Prof. Joko Buliali (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Chastine Fatichah (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Pitoyo Hartono (Chukyo University, Japan)</li>
                    <li>Dr. Darlis Herumurti (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Royyana Ijtihadie (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. K V Krishna Kishore (Vignan University, India)</li>
                    <li>Mr. Shan Sung Liew (Universiti Teknologi Malaysia, Malaysia)</li>
                    <li>Dr. Taras Maksymyuk (Lviv Polytechnic National University, Korea)</li>
                    <li>Dr. Suraya Mohammad (University Kuala Lumpur British Malaysian Institute, Malaysia)</li>
                    <li>Mrs. Nursabillilah Binti Mohd Ali (Universiti Teknikal Malaysia Melaka Malaysia)</li>
                    <li>Dr. Manoochehr Nahvi (University of Guilan, Iran)</li>
                    <li>Dr. Anders Nilsson Plymoth (Maxentric Technologies Inc.TelHoc AB, USA)</li>
                    <li>Mr. Junfei Qiu (PLA University of Science and Technology P.R., China)</li>
                    <li>Dr. Faisal Rahutomo (Sebelas Maret University, Indonesia)</li>
                    <li>Dr. Siti Rochimah (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Riyanarto Sarno (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Mr. Gulshan Shrivastava (Galgotias University, India)</li>
                    <li>Dr. Indah Agustien Siradjuddin (University of Trunojoyo Madura, Indonesia)</li>
                    <li>Dr. Ravi Subban (Pondicherry University, India)</li>
                    <li>Dr. Nanik Suciati (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Heru Suhartanto (Universitas Indonesia, Indonesia)</li>
                    <li>Dr. Erma Suryani (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Hengky Susanto (Hong Kong University of Science and Technology, Hong Kong)</li>
                    <li>Prof. Handayani Tjandrasa (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Tsuyoshi Usagawa (Kumamoto University, Japan)</li>
                    <li>Dr.Eng. I Gede Pasek Suta Wijaya (Mataram University, Indonesia)</li>
                    <li>Mr. Sven Zehl (Technische Universitat Berlin, Germany)</li>
                    <li>Rayi Yanu Tara, Ph.D. (National Taiwan Univ. of Science and Technology)</li>
                    <li>Dr. Arif Muntasa (Trunojoyo University, Indonesia)</li>
                    <li>Prof. Paul Strooper (University of Queensland, Australia)</li>
                    <li>Dr. Eng. Vecky C. Poekoel (Sam Ratulangi University, Indonesia)</li>
                    <li>Mr. Pratik Thantharate (SUNY Binghamton, USA)</li>
                    <li>Prof. Diana Purwitasari (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Arda Surya Editya (Universitas Nahdlatul Ulama Sidoarjo, Indonesia)</li>
                    <li>Dr. Bagus Setya Rintyarna (Universitas Muhammadiyah Jember, Indonesia)</li>
                    <li>Dr. Bayu Adhi Nugroho (UIN Sunan Ampel Surabaya, Indonesia)</li>
                    <li>Dr. Brian Rizqi Paradisiaca Darnoto (University of Jember, Indonesia)</li>
                    <li>Dr. Dandy Pramana Hostiadi (Institut Teknologi dan Bisnis STIKOM Bali, Indonesia)</li>
                    <li>Dr. Hanung Nindito Prasetyo (Telkom University, Indonesia)</li>
                    <li>Dr. Ibnu Febry Kurniawan (Universitas Negeri Surabaya, Indonesia)</li>
                    <li>Dr. Irwan Alnarus Kautsar (Universitas Muhammadiyah Sidoarjo, Indonesia)</li>
                    <li>Dr. Lia Farokhah (Institut Teknologi Dan Bisnis ASIA Malang, Indonesia)</li>
                    <li>Dr. Maryamah (Universitas Airlangga, Indonesia)</li>
                    <li>Dr. Nur Nafiiyah (Universitas Islam Lamongan, Indonesia)</li>
                    <li>Dr. Oviliani Yenty Yuliana (Petra Christian University, Indonesia)</li>
                    <li>Dr. Yeni Anistyasari (Universitas Negeri Surabaya, Indonesia)</li>
                    <li>Mr. Agus Muliantara (Udayana University, Indonesia)</li>
                    <li>Mr. Akhmad Irsyad (Mulawarman University, Indonesia)</li>
                    <li>Mr. Andhik Ampuh Yunanto (Politeknik Elektronika Negeri Surabaya, Indonesia)</li>
                    <li>Mrs. Arna Fariza (Politeknik Elektronika Negeri Surabaya, Indonesia)</li>
                    <li>Mr. Genrawan Hoendarto (Universitas Widya Dharma Pontianak, Indonesia)</li>
                    <li>Mr. Hanny Haryanto (Universitas Dian Nuswantoro, Indonesia)</li>
                    <li>Mr. Hendro (Universitas Widya Dharma Pontianak, Indonesia)</li>
                    <li>Mrs. Ida Ayu Gde Suwiprabayanti Putra (Universitas Udayana, Indonesia)</li>
                    <li>Mrs. Imamah (University of Trunojoyo Madura, Indonesia)</li>
                    <li>Mr. Khalid (UIN Sunan Ampel Surabaya, Indonesia)</li>
                    <li>Mrs. Kristina (Universitas Widya Dharma, Indonesia)</li>
                    <li>Mr. Meida Cahyo Untoro (Institut Teknologi Sumatera, Indonesia)</li>
                    <li>Mr. Mhd Arief Hasan (Universitas Lancang Kuning, Indonesia)</li>
                    <li>Mr. Mohammad Muzayyin Amrulloh (Universitas Negeri Malang, Indonesia)</li>
                    <li>Mr. Muhammad Ainul Yaqin (Universitas Islam Negeri Maulana Malik Ibrahim Malang, Indonesia)</li>
                    <li>Mr. Riyadi Jimmy Iskandar (Universitas Widya Dharma Pontianak, Indonesia)</li>
                    <li>Mr. Sigit Wasista (Politeknik Elektronika Negeri Surabaya, Indonesia)</li>
                </ol>
            </div>
        </div>

        {{-- Publication COMMITTEE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Publication <span class="text-secondary text-4xl lg:text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Ilham Gurat Adillion, S.Kom, M.Eng (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Dr. Adhatus Solichah Ahmadiyah, S.Kom, M.Sc. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Prof. Ary Mazharuddin Shiddiqi, Ph.D. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Ratih Nur Esti Anggraini, Ph.D. (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                </ol>
                <img
                    class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
                    src="./assets/img/Asset 5 3.png"
                    alt="icts"
                />
            </div>
        </div>
        

        {{-- Student COMMITTEE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg
                    class="h-8 w-12 shrink-0 lg:h-[60px] lg:w-24"
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Student <span class="text-secondary text-4xl lg:text-7xl">COMMITTEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                
                <ol class="flex flex-col space-y-2 list-decimal ml-6 my-6">
                    <li>Ibrahim Ferel (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                    <li>Kemas Muhammad Athariq (Institut Teknologi Sepuluh Nopember, Indonesia)</li>
                </ol>
            </div>
        </div>
    </div>

    <footer class="-mt-10 bg-primary py-4 px-5 pt-24 pb-24 lg:pb-2 lg:pt-9 lg:px-28 mx-auto items-center drop-shadow-2xl shadow-2xl z-50 rounded-t-3xl">
        <div class="lg:flex lg:flex-row font-space text-base lg:text-base font-normal text-white space-x-1.5 lg:block justify-between">
            <div>
                <p class="visible font-bold lg:block lg:text-left text-center">
                    International Conference on <br>
                    Information and Communication <br>
                    Technology and Systems (ICTS) 2027 <br>
                    29&ndash;30 September 2027, Lombok, Indonesia
                </p>
                    
            </div>
            <br></br>
            <div>
                <p class="visible item-center lg:block lg:text-left text-center">
                    <span class="font-bold">Dr. Kelly Rossa Sungkono (General Chair)</span><br>
                    Department of Informatics, Faculty of <br>
                    Information Technology, <br>
                    Institut Teknologi Sepuluh Nopember (ITS) <br>
                    Jl. Teknik Kimia, Kampus ITS, <br>
                    Sukolilo, Surabaya, Indonesia 60111 <br>
                    Email: icts.if[@t]its.ac.id
                </p>
            </div>
            <br></br>
            <div class="item-center text-center">
                <p class="font-bold mb-8">
                    “Empowering the Future through Intelligent and Connected Technologies”
                </p>
                <div class="flex flex-wrap items-center justify-center gap-6 lg:gap-8">
                    <img class="h-10 w-auto" src="./assets/img/footer/its-advancing-humanity.png" alt="Institut Teknologi Sepuluh Nopember" width="133" height="40" loading="lazy" />
                    <img class="h-10 w-auto" src="./assets/img/footer/informatics-its.png" alt="Department of Informatics, ITS" width="57" height="40" loading="lazy" />
                    <img class="h-10 w-auto" src="./assets/img/footer/ieee-indonesia-section.png" alt="IEEE Indonesia Section" width="104" height="40" loading="lazy" />
                </div>
            </div>
        </div>

        <div class="flex items-center sm:justify-between my-4 mt-8">
        </div>
    </footer>
</body>
</html>