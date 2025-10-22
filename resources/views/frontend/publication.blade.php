@extends('layout.app-pages')
@section('title','Kogi State University kabba academic publications')
@section('content')
        <section class="properties-list full featured portfolio blog">
            <div class="container">
                <section class="headings-2 pt-0 pb-0">
                    <div class="pro-wrapper">
                        <div class="detail-wrapper-body">
                            <div class="listing-title-bar">
                                <div class="text-heading text-left">
                                    <p><a href="index.html">Home </a> &nbsp;/&nbsp; <span>publication</span></p>
                                </div>
                                <h3>PUBLICATIONS</h3>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Search Form -->
                <div class="col-12 px-0 parallax-searchs">
                    <div class="banner-search-wrap">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tabs_1">
                                <div class="rld-main-search">
                                    <div class="row">
                                        <div class="rld-single-input">
                                            <input type="text" placeholder="Enter Keyword...">
                                        </div>
                                        <div class="rld-single-select ml-22">
                                            <select class="select single-select">
                                                <option value="1">Categories</option>
                                                <option value="2">Thesis</option>
                                                <option value="3">Workshop</option>
                                                <option value="3">Questions</option>
                                            </select>
                                        </div>
                                        <div class="col-xl-2 col-lg-2 col-md-4 pl-0">
                                            <a class="btn btn-yellow" href="#">Search Now</a>
                                        </div>
                                        <div class="explore__form-checkbox-list full-filter">
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="agent agent-row shadow-hover">

                            <div class="agent-content" style="float: none; min-height: 20px; width: 100%;">
                                <div class="agent-details">
                                    <h4><a href="agent-details.html">CARLS JHONS</a></h4>
                                    <p><i class="fa fa-tag icon"></i>Selling Agent</p>
                                    <p><i class="fa fa-envelope icon"></i>carls@realhome.com</p>
                                    <p><i class="fa fa-phone icon"></i>(234) 200-7813</p>
                                </div>

                            </div>
                            <div class="clear"></div>
                        </div>
                    </div>

                <nav aria-label="..." class="pt-0">
                    <ul class="pagination lis-view">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1 <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">5</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>


@endsection
