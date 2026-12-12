<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
  <title>Submission Guidelines - ICTS 2027</title>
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
                        SUBMISSION GUIDELINES
                    </p>
                    <p class="text-secondary font-medium text-3xl sm:text-4xl lg:text-3xl">
                        International Conference on Information and Communication Technology
                        and Systems (ICTS) 2027
                    </p>
                </div>
                <a href="#the-paper">
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                        Learn More!
                    </button>
                </a>
            </div>
        </div>
        
        {{-- Paper Submission --}}
        <div id="the-paper" class="mt-30 mb-16 lg:mr-96 lg:mb-32">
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
                Paper <span class="text-secondary text-4xl lg:text-7xl">SUBMISSION</span>
            </p>
            </div>
                <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    The following information is provided to help you with the paper
                    submission:
                </p>
                <ol class="flex flex-col space-y-2 list-decimal ml-6">
                    <li>
                    The length of the submitted ICTS paper is at least four pages and
                    no more than six pages.
                    </li>
                    <li>
                    All papers should meet the ICTS template, and the committee
                    reserves the right not to accept and not to proceed with any
                    documents that do not meet this template.
                    </li>
                    <li>All review processes are blind reviews.</li>
                    <li>
                    To ensure the blind review process, please do not enter the author
                    names in the paper that will be reviewed. Keep the author fields
                    as is. The author names are required for the camera-ready version
                    one.
                    </li>
                    <li>The paper should not have a page number, header or footer.</li>
                    <li>
                    The paper should be written in English, including tables and
                    figures content. The paper may be rejected due to poor English
                    writing quality.
                    </li>
                    <li>
                    All papers are subject to plagiarism checking using iThenticate.
                    The papers are expected to have a plagiarism score of less than
                    30%. The documents may be rejected due to high similarity after
                    checking with iThenticate. We will inform the authors about
                    plagiarism checking results before the review process to allow
                    authors to revise their paper(s).
                    </li>
                </ol>
                <p class="my-6 font-bold">
                    We are using the IEEE Conference Proceedings template, which can be downloaded here.
                </p>
                <div class="flex flex-row space-x-10">
                    <a href="https://www.ieee.org/conferences/publishing/templates.html" target="_blank">
                    <button class="bg-secondary py-3 px-5 text-primary rounded-lg font-bold text-base sm:text-3xl lg:text-xl hover:scale-105 transition-all duration-300 lg:px-9">
                            Download
                        </button>
                    </a>
                </div>
            
            </div>
        </div>

        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Paper Indexes --}}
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
                    Paper <span class="text-secondary text-4xl lg:text-7xl">INDEXES</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6 font-bold">
                    IEEEXplore Indexing
                </p>
                <div class="flex flex-col space-y-2">
                    Previous editions of ICTS were technically co-sponsored by IEEE, which gave accepted papers the opportunity to be indexed by IEEE Xplore. The publication and indexing arrangement for ICTS 2027 will be announced. To ensure the quality of the proceedings, the committee selects papers that are suitable for indexing. We define papers that are not suitable for indexing are papers that:
                    <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                        <li>
                            not presented or presented by someone who is not on the paper’s author list,
                        </li>
                        <li>
                            have poor written English.
                        </li>
                    </ol>
                </div>

                <p class="my-6 font-bold">
                    List of our indexed papers by IEEEXplore
                </p>
                <ol class="flex flex-col space-y-2 list-disc ml-6 my-2">
                    <li>
                        <a href="https://ieeexplore.ieee.org/document/11369509" class="hover:underline" target="_blank" rel="noopener noreferrer">2025 International Conference on Information &amp; Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/conhome/10330802/proceeding" class="hover:underline" target="_blank" rel="noopener noreferrer">2023 International Conference on Information &amp; Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/conhome/9607426/proceeding" class="hover:underline" target="_blank">2021 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8843554" class="hover:underline" target="_blank">2019 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="https://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=8259051" class="hover:underline" target="_blank">2017 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7899014" class="hover:underline" target="_blank">2016 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=7368257" class="hover:underline" target="_blank">2015 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                    <li>
                        <a href="http://ieeexplore.ieee.org/xpl/mostRecentIssue.jsp?punumber=6996713" class="hover:underline" target="_blank">2014 International Conference on Information & Communication Technology and Systems (ICTS)</a>
                    </li>
                </ol>

                <p class="my-6 font-bold">
                    Scopus Indexing
                </p>
                <div class="flex flex-col space-y-2">
                    According to IEEE Publication Policies, IEEE assures wide distribution of conference proceedings by providing abstracting and indexing of all individual conference papers for inclusion in worldwide databases (e.g. Scopus). IEEE makes every reasonable attempt to ensure that abstracts and index entries of content accepted into the program are included in databases provided by independent abstracting and indexing (A&I) services. Each A&I partner makes its own editorial decision on what content it will index. IEEE cannot guarantee entries are included in any particular database.
                </div>
                <br />
                <div class="flex flex-col space-y-2">
                    Scopus has indexed our previous conferences (ICTS 2014, ICTS 2015, ICTS 2016, ICTS 2017, ICTS 2019, and ICTS 2021).
                </div>
            </div>
        </div>

        <img
            class="hidden fixed lg:block lg:absolute lg:right-0 xl:right-0"
            src="./assets/img/Asset 5 3.png"
            alt="icts"
        />

        {{-- Registration FEE --}}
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
                    Registration <span class="text-secondary text-4xl lg:text-7xl">FEE</span>
                </p>
            </div>
            <div class="text-base mx-0 text-left lg:text-left lg:text-xl lg:-mx-4">
                <p class="my-6">
                    Registration fees for ICTS 2027 will be announced soon.
                </p>
            </div>
        </div>

        {{-- Submission PAGE --}}
        <div class="mt-30 mb-16 lg:mr-96 lg:mb-36">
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
                Submission <span class="text-secondary text-4xl lg:text-7xl">PAGE</span>
            </p>
            </div>
            <div class="ml-0 text-base lg:text-xl my-6 lg:-mx-4">
                <p>
                    All papers will be submitted through EDAS. The ICTS 2027 submission link will be announced soon.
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