@extends('layouts.landing')

@section('title', 'FAQ | ' . $_ENV['APP_NAME'])

@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Frequently Asked Questions</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="{{ route('home.index') }}">Home</a></li>
                        <li class="current">FAQs</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Frequently Asked Questions</h2>
                <div class="accordion" id="faqAccordion">
                    <!-- FAQ Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqCollapseOne" aria-expanded="true" aria-controls="faqCollapseOne">
                                What is the Tinubu Support Group about?
                            </button>
                        </h2>
                        <div id="faqCollapseOne" class="accordion-collapse collapse show" aria-labelledby="faqHeadingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The Tinubu Support Group is a political movement dedicated to promoting and supporting the
                                vision and leadership of President Bola Ahmed Tinubu. Our goal is to engage citizens and
                                encourage participation in nation-building.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqCollapseTwo" aria-expanded="false" aria-controls="faqCollapseTwo">
                                How can I become a member?
                            </button>
                        </h2>
                        <div id="faqCollapseTwo" class="accordion-collapse collapse" aria-labelledby="faqHeadingTwo"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                To become a member, visit our registration page and fill out the required information. You
                                can register as an individual or as a group.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqCollapseThree" aria-expanded="false" aria-controls="faqCollapseThree">
                                Are there any membership fees?
                            </button>
                        </h2>
                        <div id="faqCollapseThree" class="accordion-collapse collapse" aria-labelledby="faqHeadingThree"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                No, membership is completely free. However, voluntary donations are welcome to support our
                                activities and programs.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeadingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faqCollapseFour" aria-expanded="false" aria-controls="faqCollapseFour">
                                How can I stay updated on upcoming events?
                            </button>
                        </h2>
                        <div id="faqCollapseFour" class="accordion-collapse collapse" aria-labelledby="faqHeadingFour"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can stay updated by visiting our website's events page or following our social media
                                channels for the latest updates.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
