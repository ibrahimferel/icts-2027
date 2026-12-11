<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
  <title>ICTS 2027</title>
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
                        CALL FOR PAPERS —
                    </p>
                    <p class="text-secondary font-medium text-3xl sm:text-4xl lg:text-3xl">
                        International Conference on Information and Communication Technology
                        and Systems (ICTS) 2027
                    </p>
                    <p class="font-medium text-xl sm:text-2xl lg:text-xl">
                        29&ndash;30 September 2027 &middot; Lombok, Indonesia
                    </p>
                    <p class="italic text-xl sm:text-2xl lg:text-xl">
                        &ldquo;Empowering the Future through Intelligent and Connected Technologies&rdquo;
                    </p>
                </div>
                <a href="#what-is">
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- What is ICTS? --}}
        <div  id="what-is" class="mt-30 mb-16 lg:mr-96 lg:mb-32">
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
                    What is <span class="text-secondary text-4xl lg:text-7xl">ICTS?</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6">
                    <span class="lg:font-bold">The International Conference on Information and Communication Technology and Systems (ICTS) 2027</span> will be held on 29&ndash;30 September 2027 in Lombok, Indonesia, under the theme &ldquo;Empowering the Future through Intelligent and Connected Technologies&rdquo;. ICTS is an international forum for computer science, information and communication technology communities to discuss and exchange information and knowledge in their areas of interest. It aims to promote activities in research, development, and application of computer science, information and communication technology. ICTS has been organized by the Department of Informatics, Institut Teknologi Sepuluh Nopember (ITS), Surabaya, Indonesia. Previous editions were technically co-sponsored by IEEE, with proceedings published in IEEE Xplore and indexed in Scopus.
                </p>
            </div>

        </div>

        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0 -mt-24 lg:-mt-56"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Important Dates --}}
        <div class="mb-16 lg:mr-96 lg:mb-32">
            <div class="flex items-center -mx-5 lg:-mx-36 space-x-4 lg:space-x-8">
                <svg 
                    width="96"
                    height="60"
                    viewBox="0 0 96 60"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="95.3547" height="60" fill="#E2FF56" />
                </svg>
                <p class="font-space text-4xl font-extrabold lg:text-6xl">
                    Important <span class="text-secondary text-4xl lg:text-7xl">DATES</span>
                </p>
            </div>
            <div class="mx-0 text-base lg:text-xl lg:-mx-4">
                <ul class="my-8 space-y-3">
                    <li><span class="font-bold">Paper submission deadline:</span> To be announced</li>
                    <li><span class="font-bold">Notification of acceptance:</span> To be announced</li>
                    <li><span class="font-bold">Camera-ready submission:</span> To be announced</li>
                    <li><span class="font-bold">Conference:</span> <span class="text-secondary font-bold">29&ndash;30 September 2027</span>, Lombok, Indonesia</li>
                </ul>
                <p class="my-5 italic">Important dates will be published here once confirmed by the organizing committee.</p>
                <p class="my-5">
                    The conference scope, but not limited to, is as follows:
                </p>
                <div class="ml-6 lg:space-x-20 lg:flex lg:flex-row">
                    <ol class="space-y-2 list-disc my-2 lg:flex lg:flex-col">
                        <li>Bioinformatics/Biomedical Applications</li>
                        <li>Big Data</li>
                        <li>Computer Network and Architecture</li>
                        <li>Content-Based Multimedia Retrieval</li>
                        <li>Digital Forensic</li>
                        <li>Distributed System</li>
                        <li>E-Learning</li>
                        <li>Enterprise Information System</li>
                        <li>Formal Methods</li>
                        <li>Geographic Information System (GIS)</li>
                        <li>High-Performance Computing</li>
                        <li>Human-Computer Interaction</li>
                        <li>Image Processing</li>
                    </ol>
                    <ol class="space-y-2 list-disc my-2 lg:flex lg:flex-col">
                        <li>Information Retrieval</li>
                        <li>Infrastructure Systems and Services</li>
                        <li>Intelligent Systems</li>
                        <li>Knowledge Data Discovery</li>
                        <li>Modelling Simulation and Applied Computing</li>
                        <li>Multimedia Application</li>
                        <li>Network Security</li>
                        <li>Parallel Programming</li>
                        <li>Pattern Recognition</li>
                        <li>Remote Sensing</li>
                        <li>Robotic</li>
                        <li>Software Engineering</li>
                        <li>Ubiquitous System and Infrastructure</li>
                    </ol>
                </div>
            </div>
        </div>
        
        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Keynote Speakers --}}
        <div class="mb-16 lg:mr-48 lg:mb-32">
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
                    Keynote <span class="text-secondary text-4xl lg:text-7xl">SPEAKERS</span>
                </p>
            </div>
            <div class="text-base mx-0 lg:text-xl lg:-mx-4">
                <p class="my-6">
                    Keynote speakers for ICTS 2027 will be announced soon.
                </p>
            </div>
        </div>

        {{-- Location and Venue --}}
        <div class="mb-16 lg:mb-36">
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
                    Location and <span class="text-secondary text-4xl lg:text-7xl">VENUE</span>
                </p>
            </div>
            <div class="mx-0 text-base lg:text-xl lg:-mx-4">
                <p class="my-6">
                    <span class="font-bold">ICTS 2027 will be held in Lombok, Indonesia.</span> The venue and attendance format will be announced soon.
                </p>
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
                    <span class="font-bold">Dr. Kelly Rossa Sungkono, S.Kom., M.Kom. (General Chair)</span><br>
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