<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plumiozimw : Thanks for subscribing!</title>

    <meta property="og:title" content="Plumiozimw : Thanks for subscribing!" />
    <meta property="og:image" content="logo-black.svg"/>
    
    <meta property="og:description" content="Plumiozimw : Thanks for subscribing!">
    <meta name="description" content="Plumiozimw : Thanks for subscribing!">
    
        

    <link rel="shortcut icon" href="logo-black.svg" type="image/x-icon" />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Display:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&display=swap" rel="stylesheet" />

    <style>
        * {
            box-sizing: border-box;
        }

        body{
            direction: ltr;
            font-family: 'Noto Sans Display', sans-serif !important;
            font-size: 17px;
            margin: 0;
            padding: 0px;
            line-height: 1.3;
        }

        body >div {
            overflow: hidden;
        }

        a {
            text-decoration: none;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            margin-top: 0;
            margin-bottom: 0;
        }

        ul {
            padding-left: 0;
            margin-top: 0;
            margin-bottom: 0;
            padding-inline-start: 0;
        }

        img {
            display: block;
        }

        .link {
            text-decoration: none;
        }

        .link:hover,
        .link:focus {
            color: inherit;
            cursor: pointer;
        }

        .list {
            list-style: none;
        }

        .title {
            display: inline-block;
            border-radius: 65px;
            color: var(--white);
            background: var(--accent-color);
            text-transform: inherit;
            line-height: 1.3;
            margin-bottom: 25px;
            padding: 9px 14px;
            text-align: center;
            font-size: clamp(17px, 4vw, 19px);
        }
        .main-cont li {
            margin: 0 25px;
            list-style: circle;
        }
        .prim-pad {
            padding: 103px 0;
        }
        .priv-cont {
            padding: 0 14px;
        }
        .priv-cont li {
            margin: 0 25px;
            list-style: circle;
        }
        .container-l08 {
            padding-left: 14px;
            padding-right: 14px;
            margin-left: auto;
            margin-right: auto;
            max-width: 1200px !important;
        }

        @media screen and (min-width: 576px) and (max-width: 991px) {
            .container-l08 {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        @media screen and (min-width: 992px) {
            .container-l08 {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        :root {
            --accent-color: #ff7c44;
            --dark-color: #023341;
            --white: #f9f3f3;
        }

.flex {
  display: flex;
  flex-direction: column;
}

@media screen and (min-width: 576px) {
  .flex {
    flex-direction: row-reverse;
  }
}

.column {
  flex-direction: column;
}

.header-l08 {
    position: relative;
    z-index: 2;
}

.header-right {
    position: absolute;
    top: 0;
    bottom: 0;
    right: 0;
    left: 0;
    clip-path: polygon(75% 0, 100% 0, 100% 100%, 85% 100%);
    height: 100%;
}

.header-left {
    position: relative;
}

.header-left-top {
    display: none;
    background: var(--white);
    font-size: 13px;
    color: #44000D;
    justify-content: space-between;
    padding: 16px 25% 16px 41px;
}

.header-left-bottom {
    position: relative;
    background: linear-gradient(35deg, var(--accent-color) 5%, #104b59 5%);
    padding: 0 calc(25% - 5%) 0 41px;
    justify-content: space-between;
    color: var(--white);
}

.header-right-top {
    display: none;
    background: #104b59;
    text-align: center;
    color: var(--white);
    font-size: 13px;
    padding: 16px 41px  16px calc(75% + 41px);
}

.header-right-bottom {
    display: none;
    background: var(--accent-color);
    padding: 16px 41px 16px calc(80% + 41px);
    justify-content: center;
    text-align: center;
}

.header-left-bottom a {
    padding: 16px 0;
}

.header-contacts {
    color: inherit;
    display: flex;
    gap: 9px;
    word-break: break-all;
}

.header-contacts svg {
    color: var(--accent-color);
    height: 20px;
}

.wa-contact {
    background: #104b59;
    text-transform: uppercase;
    color: var(--white);
    font-size: 12px;
    padding: 9px 14px;
}

.logo-l08 {
    flex: 1;
}

.logo-l08 a {
    align-items: center;
    line-height: 1.3;    font-size: 34px;
    font-weight: 700;
    gap: 16px;
    color: inherit;
}

@media screen and (max-width: 575px) {
    .logo-l08 a {
        align-items: center;
        text-align: center;
        flex-direction: column-reverse;
    }
}

@media screen and (min-width: 991px) {
    .header-left-top, 
    .header-right-top,
    .header-right-bottom {
        display: flex;
    }
}


.logo-l08 img {
    height: 52px;
}

.menu ul {
    height: 100%;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 38px;
}

.menu li {
    height: 100%;
}

.menu ul a {
    height: 100%;
    position: relative;
    display: inline-block;
    padding-right: 9px;
    padding-left: 9px;
    font-size: 18px;
    color: var(--white);
    text-transform: capitalize;
    align-content: center;
}

.menu a::after {
    display: none;
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: var(--accent-color);
    height: 3px;
}

.menu a:hover {
    background: #295d6b;
}

.menu a:hover:after {
    display: block;
}

.menu-icon {
    z-index: 2;
    position: absolute;
    display: none;
    width: 25px;
    height: 25px;
    cursor: pointer;
    top: 25px;
    right: 25px;
}

@media (max-width: 990px) {
  .menu-icon {
    display: flex;
    justify-content: center;
    align-items: center;
  }
}

.menu-icon-line {
  position: relative;
  width: 25px;
  height: 3px;
  background-color: var(--white);
}

.menu-icon-line::before {
  position: absolute;
  left: 0;
  top: calc(-3px * 2);
  content: "";
  width: 25px;
  height: 3px;
  background-color: var(--white);
  transition: transform 0.2s ease-in, top 0.2s linear 0.2s;
}

.menu-icon-line::after {
  position: absolute;
  left: 0;
  top: calc(3px * 2);
  content: "";
  width: 25px;
  height: 3px;
  background-color: var(--white);
  transition: transform 0.2s ease-in, top 0.2s linear 0.2s;
}

.menu-icon.menu-icon-active .menu-icon-line {
  background-color: transparent;
}

.menu-icon.menu-icon-active .menu-icon-line::before {
  transform: rotate(45deg);
  top: 0;
  transition: top 0.2s linear, transform 0.2s ease-in 0.2s;
}

.menu-icon.menu-icon-active .menu-icon-line::after {
  transform: rotate(-45deg);
  top: 0;
  transition: top 0.2s linear, transform 0.2s ease-in 0.2s;
}

.mobile-nav {
    z-index: 1;
    display: block;
    position: absolute;
    right: -395px;
    top: 0;
    width: 395px;
    padding: calc(
    41px * 2) 41px;
    background-color: #0a556a;
    transition: transform 0.4s ease-in;
    box-sizing: border-box;
    clip-path: polygon(0 0, 100% 0%, 100% 92%, 73% 98%, 0 86%);
    background-image: linear-gradient(17deg, var(--accent-color) 14%, transparent 14%), linear-gradient(-25deg, var(--accent-color) 8%, transparent 8%), linear-gradient(114deg, var(--dark-color), var(--dark-color), #0233413b);
}

@media (max-width: 768px) {
  .mobile-nav {
    width: 320px;
    right: -320px;
  }
}
@media (max-width: 990px) {
  .menu {
    display: none;
  }
}

.mobile-nav--active {
  transform: translateX(-100%);
  direction: initial;
}

.mobile-nav__list {
  list-style-type: none;
}

.mobile-nav__item {
  margin-bottom: 25px;
  width: 150%;
  margin-left: -25%;
  position: relative;
  text-align: center;
}

.mobile-nav__link {
  color: var(--white);
  text-decoration: none;
  font-weight: 500;
  font-size: 26px;
  transition: all 0.3s ease-in-out;
}

.mobile-nav__item::after {
    content: '';
    opacity: 0;
    position: absolute;
    bottom: 0;
    left: 0;
    background: var(--accent-color);
    width: 100%;
    transition: all 0.3s ease-in-out;
    height: 3px;
}

.mobile-nav__item:hover {
    background: #295d6b;
}

.mobile-nav__item:hover:after {
    opacity: 1;
}

.hero-l08 {
    position: relative;
}

.hero-l08 > div:first-child {
    clip-path: polygon(0 0, 100% 0%, 100% 92%, 73% 98%, 0 86%);
    background-image: linear-gradient(5deg, var(--accent-color)17%, transparent 17%), linear-gradient(-9deg, var(--accent-color)10%, transparent 10%), linear-gradient(114deg, var(--dark-color), var(--dark-color), #0233413b), url('pics/body-bg_Jo0.jpg');
    padding: 278px 0 202px 0;
}

@media screen and (min-width: 991px) {
    .hero-l08 > div:first-child {
        padding: 66px 0 103px 0;
        height: 425px;
        align-content: center;
    }
    .hero-content {
        width: 50%;
    }
    .hero-content h1 {
    font-size: clamp(24px, 2vw, 26px);
    }
}

@media screen and (min-width: 1200px) {
    .hero-content {
        width: 70%;
    }
}

.hero-content {
    margin: 0 auto;
    text-align: center;
    color: var(--white);
}

.hero-content h1 {
    font-size: clamp(18px, 6vw, 26px);
    line-height: 1.3;
}

.hero-content div {
    margin-top: 57px;
}

.hero-dec-top {
    position: absolute;
    left: -2%;
    top: -13%;
    aspect-ratio: 1;
    width: 295px;
}

@media screen and (min-width: 991px) {
    .hero-dec-top {
        top: -23%;
    }
}

.hero-dec-top img {
    position: relative;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    z-index: 1;
}

.hero-dec-top::after {
    content: '';
    background: var(--accent-color);
    position: absolute;
    right: 0;
    bottom: -4%;
    border-radius: 50%;
    width: 106%;
    height: 102%;
    z-index: 0;
}

.about-l08 {
    background-image: url(pics/fade_N1q0.png);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: 0 0;
    margin-top: calc(-258px / 2);
    padding: 258px 0 117px 0;
}

.about-l08 .flex {
    gap: 57px;
}

.about-l08 .flex >div {
    flex: 1;
}

.benefits-l08 {
    background-color: var(--white);
    box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    border-left: solid 3px var(--accent-color);
    padding: 20px;
}

.benefits-l08 ul {
    flex-wrap: wrap;
}

.benefits-l08 li {
    color: var(--dark-color);
    font-size: 17px;
    line-height: 1.3;
    direction: initial;

}

.benefits-l08 li::before {
    content: '';
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg' fill='none'%3e%3cpath fill='%23ff7c44' stroke='%23ff7c44' stroke-width='2' fill-rule='evenodd' d='M2.293 15.293a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414l-6-6a1 1 0 00-1.414 1.414L7.586 10l-5.293 5.293zm8 0a1 1 0 101.414 1.414l6-6a1 1 0 000-1.414l-6-6a1 1 0 10-1.414 1.414L15.586 10l-5.293 5.293z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: 0 0;
    background-size: cover;
    width: 16px;
    aspect-ratio: 1;
    display: inline-block;
    margin-right: 14px;
}

.parent {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    grid-template-rows: repeat(7, 80px);
    grid-column-gap: 0px;
    grid-row-gap: 0px;
    direction: initial;
}

.div1 { grid-area: 1 / 1 / 6 / 5;
    padding-left: 14px; }
.div2 { grid-area: 1 / 5 / 4 / 7; }
.div3 { grid-area: 6 / 1 / 8 / 3; 
    background: var(--accent-color);
    padding: 25px;
    border-bottom-left-radius: 100px;
    text-align: center;
    line-height: 1.3;}
.div4 { grid-area: 7 / 3 / 8 / 6; 
    background: var(--accent-color);
    align-content: center;}
.div5 { grid-area: 7 / 6 / 8 / 7;
    background-image: url('img/dots-nine-fill-svgrepo-com.svg');
    background-size: 50%;
    background-repeat: repeat; }
.div6 { grid-area: 4 / 3 / 7 / 7; }

.div1 div {
    overflow: hidden;
    border-top-left-radius: 65px;
    border-left: solid 10px #e6f9fa;
    height: 100%;
}
.div1 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.div2 img {
    object-fit: contain;
}

.div3 p {
    color: var(--white);
    margin: 0;
    font-size: 19px;
    padding: 9px;
    line-height: 1.1;
}

@media screen and (max-width: 990px) {
    .div3 p,
    .div4 h3 {
        display: none;
    }
}

.div3 span {
    font-weight: 700;
    font-size: 42px;
}

.div4 h3 {
    color: var(--white);
    font-size: 19px;
    line-height: 1.1;
    text-align: center;
    padding: 9px;
}

.div6 div {
    overflow: hidden;
    height: 100%;
    border-top-right-radius: 25px;
    border: solid 9px var(--white);
}
.div6 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.stats-l08 {
    background-image: linear-gradient(to top, #013644c7, #013644c7), url('pics/body-bg_Jo1.jpg');
    background-position: 0 0;
    background-repeat: no-repeat;
    background-size: cover;
    padding: 117px 0;
}

.stats-l08_list {
    justify-content: space-between;
    gap: 38px;
    margin: 0 auto;
}

.stats-l08_item {
    background: #1c4e59;
    flex: 1;
    color: var(--white);
    flex-direction: row-reverse;
    border: dashed 2px #066569;
    gap: 16px;
    padding: 20px;
    border-radius: 16px;
    justify-content: center;
    max-width: 395px;
    margin: 0 auto;
}

@media screen and (min-width: 576px) and (max-width: 990px) {
    .stats-l08_list {
        flex-wrap: wrap;
    }
}

.stats-l08_item svg {
    fill: var(--accent-color);
    color: var(--accent-color);
    width: 83px;
}

.stats-l08_item h3 {
    font-size: 34px;
    line-height: 1;
}

.stats-l08_item p {
    margin: 0;
}

.services-l08 {
    background-image: url(img/proud2.png), url(img/proud1.png);
    background-position:  top right, bottom left;
    background-size:  157px, 150px;
    background-repeat: no-repeat;
    padding: 117px 0 calc(117px * 2) 0;
    background-color: #f2f7fa;
}

.title-wrap {
    text-align: center;
    width: 80%;
    margin: 0 auto 41px auto;
}
.services-l08 h3 {
    color: var(--dark-color);
}

.services-l08 h4 {
    color: var(--dark-color);
}

.services__list {
    gap: 20px;
}

.services__item {
    flex: 1;
}

@media screen and (min-width: 576px) and (max-width: 990px) {
    .services__list {
        flex-wrap: wrap;
    }
    .services__item {
        flex: calc((100% - 20px) / 2);
    }
}


.img-wrap {
    clip-path: polygon(0 0, 100% 0%, 100% 72%, 0% 100%);
    margin-bottom: -50%;
    height: 277px;
}

.img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.content-wrap {
    padding: 20px;
    border-radius: 14px;
    margin-left: 25px;
    background: var(--white);
    z-index: 1;
    position: relative;
}

.content-wrap p {
    margin: 0;
    color: #1b3e38;
}

.main-article {
    padding: 117px 0;
}

.main-article >.container-l08 > .flex  {
    gap: 57px;
    justify-content: space-between;
}

.main-article h3 {
    font-size: clamp(26px, 6vw,47px);
    font-weight: 700;
    line-height: 1.3
}

.graphic {
    position: relative;
    shape-outside: circle(50%);
    border-radius: 50%;
    align-content: center;
    background: var(--accent-color);
    aspect-ratio: 1;
    max-width: 395px;
    margin: 25px;
    box-shadow: inset 0 0 20px #5c4c2e;
}

@media screen and (min-width: 576px) {
    .graphic {
        float: left;
        width: 50%;
    }
}

.graphic::after {
    content: '';
    border-radius: 50%;
    position: absolute;
    width: 100%;
    height: 100%;
    left: -10%;
    top: 0;
    border: solid 3px var(--accent-color);
}

.graphic div {
    overflow: hidden;
    border-radius: 50%;
    height: 100%;
    align-content: center;
}

.graphic img {
    width: 100%;
}

.main-price-l08 {
    background-color: var(--accent-color);
    padding: 9px;
    border-radius: 16px;
}


.main-price-l08 .flex {
    flex-direction: column;
    padding: 25px;
    border-radius: 16px;
    border: dashed 1px var(--white);
    text-align: right;
}

.main-price-l08 span {
    color: var(--white);
    line-height: 1.3;
}

.main-price-l08 .price-l08 {
    font-size: 34px;
    700
}

.main-article ul,
.main-article ol {
    margin: 0 38px;
}

.form-comment {
    background-image: url('pics/fade_N1q1.png'), linear-gradient(to right, transparent 33%, #0f3f4d 33%, #0f3f4d), url('pics/fade_N1q2.png'), linear-gradient(to right, #f0feff, #f0feff);
    background-repeat: no-repeat;
    background-size: 67% 100%, 100%, 100%, 100%;
    background-position: top right, 0 0, 0 0, 0 0;
    padding: 117px 0;
}   

.form-comment .container-l08 >.flex {
    gap: 38px;
}

@media screen and (min-width: 576px) {
    .form-comment .container-l08 >.flex {
        flex-direction: column;
    }
}

@media screen and (min-width: 768px) {
    .form-comment .container-l08 >.flex {
        flex-direction: row;
    }
}

.form-part {
    flex: 1;
}
.form-part-inner {
    background: var(--accent-color);
    padding: 38px;
    border-radius: 20px;
}


.form-part h2 {
    color: var(--white);
    text-align: center;
    margin-bottom: 26px;
    font-size: 26px;
}

.form-l08 {
    display: flex;
    flex-direction: column;
}

.input-field--column-element,
.textarea-field--column-element,
.form-control {
    border: 0;
    padding: 14px 16px;
	border-radius: 3px;
	background: var(--white);
	width: 100%;
	color: #212529;
	margin-bottom: 16px;
    display: block;
	outline: none;
	font-size: 15px;
	line-height: 1.3;
	-moz-transition: all 0.3s ease-in-out;
	-o-transition: all 0.3s ease-in-out;
	-webkit-transition: all 0.3s ease-in-out;
	-ms-transition: all 0.3s ease-in-out;
	transition: all 0.3s ease-in-out;
}

.textarea-field--column-element {
    height: 52px;
}

.input-field--column-element::placeholder,
.textarea-field--column-element::placeholder,
.form-control {
    color: var(--dark-color);
    font-size: 15px;
    line-height: 1.3;
}

.form-l08 > label {
    display: block;
    font-weight: 500;
    font-size: 17px;
    line-height: 1.3;
    margin-bottom: 9px;
    padding: 0;
    color: var(--white);
}

.form-l08-check {
    margin-bottom: 16px;
}

.form-l07-check-label a {
    color: var(--dark-color);
}

.comments {
    flex: 1;
}

.wrapper-for-arrows {
	position: relative;
	border-radius: 14px;
    background-color: #078480;
    padding: 0 25px 20px 25px;
}

.wrapper-for-arrows::after {
    content: '';
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg fill='%23ff7c44' viewBox='0 0 64 64' version='1.1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' xml:space='preserve' xmlns:serif='http://www.serif.com/' style='fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;'%3e%3crect id='Icons' x='-1216' y='0' width='1280' height='800' style='fill:none;'/%3e%3cg id='Icons1' serif:id='Icons'%3e%3cg id='Strike'%3e%3c/g%3e%3cg id='H1'%3e%3c/g%3e%3cg id='H2'%3e%3c/g%3e%3cg id='H3'%3e%3c/g%3e%3cg id='list-ul'%3e%3c/g%3e%3cg id='hamburger-1'%3e%3c/g%3e%3cg id='hamburger-2'%3e%3c/g%3e%3cg id='list-ol'%3e%3c/g%3e%3cg id='list-task'%3e%3c/g%3e%3cpath id='quote-2' d='M36.806,51.968l0,-8.026c2.537,-0.14 4.458,-0.604 5.761,-1.391c1.304,-0.786 2.22,-2.063 2.749,-3.829c0.528,-1.766 0.793,-4.293 0.793,-7.581l-9.303,0l0,-19.147l19.081,0l0,18.203c0,7.519 -1.612,13.028 -4.836,16.525c-3.225,3.497 -7.973,5.246 -14.245,5.246Zm-28.806,0l0,-8.026c2.537,-0.14 4.457,-0.586 5.761,-1.338c1.304,-0.752 2.247,-2.029 2.828,-3.83c0.581,-1.801 0.872,-4.345 0.872,-7.633l-9.461,0l0,-19.147l19.186,0l0,18.203c0,7.519 -1.603,13.028 -4.809,16.525c-3.207,3.497 -7.999,5.246 -14.377,5.246Z' style='fill-rule:nonzero;'/%3e%3cg id='trash'%3e%3c/g%3e%3cg id='vertical-menu'%3e%3c/g%3e%3cg id='horizontal-menu'%3e%3c/g%3e%3cg id='sidebar-2'%3e%3c/g%3e%3cg id='Pen'%3e%3c/g%3e%3cg id='Pen1' serif:id='Pen'%3e%3c/g%3e%3cg id='clock'%3e%3c/g%3e%3cg id='external-link'%3e%3c/g%3e%3cg id='hr'%3e%3c/g%3e%3cg id='info'%3e%3c/g%3e%3cg id='warning'%3e%3c/g%3e%3cg id='plus-circle'%3e%3c/g%3e%3cg id='minus-circle'%3e%3c/g%3e%3cg id='vue'%3e%3c/g%3e%3cg id='cog'%3e%3c/g%3e%3cg id='logo'%3e%3c/g%3e%3cg id='radio-check'%3e%3c/g%3e%3cg id='eye-slash'%3e%3c/g%3e%3cg id='eye'%3e%3c/g%3e%3cg id='toggle-off'%3e%3c/g%3e%3cg id='shredder'%3e%3c/g%3e%3cg id='spinner--loading--dots-' serif:id='spinner [loading, dots]'%3e%3c/g%3e%3cg id='react'%3e%3c/g%3e%3cg id='check-selected'%3e%3c/g%3e%3cg id='turn-off'%3e%3c/g%3e%3cg id='code-block'%3e%3c/g%3e%3cg id='user'%3e%3c/g%3e%3cg id='coffee-bean'%3e%3c/g%3e%3cg id='coffee-beans'%3e%3cg id='coffee-bean1' serif:id='coffee-bean'%3e%3c/g%3e%3c/g%3e%3cg id='coffee-bean-filled'%3e%3c/g%3e%3cg id='coffee-beans-filled'%3e%3cg id='coffee-bean2' serif:id='coffee-bean'%3e%3c/g%3e%3c/g%3e%3cg id='clipboard'%3e%3c/g%3e%3cg id='clipboard-paste'%3e%3c/g%3e%3cg id='clipboard-copy'%3e%3c/g%3e%3cg id='Layer1'%3e%3c/g%3e%3c/g%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-size: contain;
    background-position: 0 0;
    position: absolute;
    height: 83px;
    aspect-ratio: 1;
    right: 10%;
    top: calc(-83px / 2);
}

.review-wrap {
	display: flex;
	flex-direction: column;
	width: 100%;
    position: relative;
    z-index: 1;
    margin-top: 85px;
    direction: initial;
}

#imgDiv {
    position: relative;
	border-radius: 50%;
	width: 116px;
	height: 116px;
	position: relative;
	background-size: cover;
    margin-top: calc(-116px / 2);
}

#imgDiv::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translateX(-50%);
    background-color: var(--accent-color);
    width: calc(116px + 9px);
    height: calc(116px + 9px);
    clip-path: circle(50.0% at 50% 0);
    z-index: -1;
}

.comment-group {
    width: 80%;
    margin: 0 auto;
    gap: 38px;
    margin-top: 38px;
}

#description {
	font-size: calc(0.8rem + 0.3vmin);
	width: 70%;
	color: var(--white);
	line-height: 2rem;
    margin: 0 auto;
}

.comment-group > .flex {
    justify-content: space-between;
    gap: 38px;
    color: var(--white);
}

@media screen and (min-width: 576px) and (max-width: 768px) {
    .comment-group > .flex {
        flex-direction: column;
    }
}

#personName {
	font-size: calc(1rem + 0.5vmin);
	letter-spacing: calc(0.1rem + 0.1vmin);
	font-weight: bold;
}

#profession {
	font-size: calc(0.8rem + 0.3vmin);
	margin-bottom: calc(0.7rem + 0.5vmin);
}

.rating-wrap {
    flex-direction: row;
    gap: 14px;
}

#rating {
    color: var(--accent-color);
}

.arrow-wrap {
	position: absolute;
	top: 50%;
    z-index: 1;
}

.arrow {
	width: calc(1.4rem + 0.6vmin);
	height: calc(1.4rem + 0.6vmin);
	border: solid var(--accent-color);
	border-width: 0 calc(0.5rem + 0.2vmin) calc(0.5rem + 0.2vmin) 0;
	cursor: pointer;
	transition: transform 0.3s;
}

.arrow:hover {
	transition: 0.3s;
	transform: scale(1.15);
}

.left-arrow-wrap {
	left: 5%;
	transform: rotate(135deg);
	-webkit-transform: rotate(135deg);
}

.right-arrow-wrap {
	transform: rotate(-45deg);
	-webkit-transform: rotate(-45deg);
	right: 5%;
}

.move-head {
	animation: moveHead 1.55s infinite;
	animation-delay: -0.8s;
}

@keyframes moveHead {
	0% {
	}
	25% {
		transform: translate(0.5rem, 1rem) rotate(5deg);
	}
	100% {
		transform: translate(0, 0) rotate(-5deg);
	}
}

@media screen and (max-width: 900px) {
	.content-wrapper {
		width: 100%;
	}
}

.partners-l08 {
    margin-top: -117px;
}

.partners-l08 .container-l08 {
    position: relative;
    flex-direction: row-reverse;
    padding: 9px;
    background-color: var(--accent-color);
    border-radius: 20px;
}

.partners-l08__img {
    clip-path: polygon(0 0, 60% 0, 100% 100%, 40% 100%);
    height: 100%;
    width: 40%;
    position: absolute;
    top: 0;
    right: 10%;
}

.partners-l08__img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.partners-l08__list {
    border: dashed 1px var(--white);
    border-radius: 16px;
    padding: 25px;
    direction: initial;

}

.partners-l08__list ul {
    width: 60%;
    flex-wrap: wrap;
    justify-content: space-around;
    align-items: center;
    gap: 20px;
}

.partners-l08__list img {
    object-fit: contain;
    width: 100%;
    height: 100px;
    filter: grayscale(1);
}

.partners-l08__list li:hover img,
.partners-l08__list li:focus img {
    filter: grayscale(0);
}

.htw-l08 {
    padding: 117px 0;
}

.htw-l08 h3 {
    color: var(--dark-color);
    font-size: 18px;
}

.htw-l08__list {
    flex-direction: column;
    justify-content: space-between;
    gap: 57px;
    margin-top: 117px;
}

.htw-l08__item {
    flex: 1;
    margin-bottom: auto;
    gap: 41px;
}

.htw-l08-graph-wrap {
    position: relative;
    width: 80%;
    margin: 0 auto;
    max-width: 364px;
}

.htw-l08-graph-wrap > div {
    position: absolute;
    left: 0;
    transform: translate(-50%, -50%);
    border-radius: 50%;
    aspect-ratio: 1;
    height: calc(26px * 2);
    line-height: 1.3;
    text-align: center;
    font-size: 26px;
    background-color: var(--accent-color);
    color: var(--white);
    align-content: center;
}

.htw-l08-graph-wrap img {
    aspect-ratio: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px;
}

.htw-l08-graph-wrap::before {
    content: '';
    position: absolute;
    top: -10%;
    right: -30%;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg fill='%23ff7c44' viewBox='0 0 256 256' id='Flat' xmlns='http://www.w3.org/2000/svg'%3e%3cpath d='M60,48A12,12,0,1,0,72,60,12.01375,12.01375,0,0,0,60,48Zm68,0a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,128,48Zm68,24a12,12,0,1,0-12-12A12.01375,12.01375,0,0,0,196,72ZM60,184a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,60,184Zm68,0a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,128,184Zm68,0a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,196,184ZM60,116a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,60,116Zm68,0a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,128,116Zm68,0a12,12,0,1,0,12,12A12.01375,12.01375,0,0,0,196,116Z'/%3e%3c/svg%3e");
    background-repeat: repeat;
    background-size: 50px;
    background-position: top right;
    width: 116px;
    height: 116px;
    z-index: -1;
}

.htw-l08-graph-wrap::after {
    content: '1';
    position: absolute;
    bottom: -10%;
    right: -30%;
    z-index: -1;
    color: #e6fafb;
    font-size: 167px;
    line-height: 1;
    font-weight: 700
}

.htw-l08__item:nth-child(2) .htw-l08-graph-wrap::after {
    content: '2';
}

.htw-l08__item:nth-child(3) .htw-l08-graph-wrap::after {
    content: '3';
}

.htw-l08-content-wrap {
    color: var(--dark-color);
    line-height: 1.3;
    font-size: 17px;.
    font-weight: 500;
}
@media screen and (min-width: 756px) {
    .htw-l08 h3 {
        width: 50%;
    }
    .htw-l08__list {
        flex-direction: row;
        margin-top: -117px;
        gap: 10%;
    }
    .htw-l08__item:nth-child(1) {
        margin-top: calc(41px * 6);
    }
    .htw-l08__item:nth-child(2) {
        margin-top: calc(41px * 3);
    }

    .htw-l08__item:nth-child(3) {
        margin-top: -41px;
    }
}

.subscribe {
    background-image: url('pics/fade_N1q3.png'), linear-gradient(to top, var(--dark-color), var(--dark-color));
    background-position: 0 0;
    background-repeat: no-repeat;
    background-size: cover;
    padding: 41px 0;
}

.subscribe > .flex {
    align-items: center;
    justify-content: space-between;
    gap: 38px;
}

.subscribe .logo-l08{
    color: var(--white); 
}

.subs-title {
    color: var(--white);
    padding-left: 25px;
    border-left: solid 3px var(--accent-color);
}

.footer-l08 {
    background-image: linear-gradient(to top, #023341e6, #023341e6), url('pics/body-bg_Jo2.jpg');
    background-position: 0 0;
    background-repeat: no-repeat;
    background-size: cover;
    padding: 41px 0;
}

.services-cons-part {
    justify-content: space-around;
    align-items: center;
    gap: 57px;
    margin-bottom: 57px;
}

.services-cons {
    flex: 2;
    background-color: var(--accent-color);
    padding: 20px;
    border-radius: 14px;
    text-align: center;
}
.services-cons h4 {
    color: var(--white);
}

.services-cons-part ul {
    flex: 1;
}

.services-cons-part li {
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 9px;
}

.services-cons-part li a {
    color: var(--white);
}

.services-cons-part li::before {
    content: '';
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' class='ionicon' viewBox='0 0 512 512'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='48' d='M268 112l144 144-144 144M392 256H100'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
    display: inline-block;
    width: 27px;
    height: 9px;
}

.services-cons-part li:hover a,
.services-cons-part li:focus a {
    color: var(--accent-color);
}

.services-cons-part li:hover:before,
.services-cons-part li:focus:before {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' class='ionicon' viewBox='0 0 512 512'%3e%3cpath fill='none' stroke='%23ff7c44' stroke-linecap='round' stroke-linejoin='round' stroke-width='48' d='M268 112l144 144-144 144M392 256H100'/%3e%3c/svg%3e");
}

.map {
    overflow: hidden;
    flex: 1;
    border: solid 3px var(--accent-color);
    border-radius: 14px;
}

.map iframe {
    display: block;
    max-height: 379;
}


.footer-contacts {
    background-color: #224e57c9;
    margin-bottom: 38px;
    border-bottom: 3px solid var(--accent-color);
    border-radius: 14px;
    direction: initial;
}

.footer-contacts ul {
    justify-content: space-evenly;
    padding: 16px;
    gap: 57px;
}

.footer-contacts__item {
    flex: 1;
}

.footer-contacts__item a,
.footer-contacts__item > p {
    color: var(--white);
    gap: 14px;
    word-break: break-word;
}

.footer-icon {
    border-radius: 50%;
    border: dashed 1px var(--white);
    aspect-ratio: 1;
    width: 83px;
    color: var(--white);
}

.footer-icon svg {
    top: 50%;
    width: 60%;
    transform: translate(-50%, -50%);
    left: 50%;
    position: relative;
    color: var(--white);
}

.footer-contacts-context {
    gap: 14px;
}

.footer-contacts-context p {
    color: var(--accent-color);
    margin: 0;
    font-size: 15px;
    text-transform: inherit;
}

.footer-contacts-context h4 {
    color: var(--white);
    font-weight: 500;
    line-height: 1.3;
}

.footer-bottom {
    color: var(--white);
    justify-content: space-between;
    align-items: center;
    gap: 57px;
}

.copyright {
    color: var(--white);
}

.copyright span {
    color: var(--accent-color);
}

.footer-bottom ul {
    flex-wrap: wrap;
    flex-direction: row-reverse;
}

.link-politics {
    color: var(--white);
    padding: 9px;
}

@media screen and (min-width: 576px) and (max-width: 767px) {
    .subscribe > .flex {
        flex-direction: column;
    }
    .map {
        display: none;
    }
    .footer-contacts__item a {
        flex-direction: column;
    }
}

.content-block ul {
        margin-left: 20px;
    }

.btn1 {
    display: flex;
    align-items: center;
    justify-content: center;
    outline: none;
    cursor: pointer;
    background-image: linear-gradient(to top, #D8D9DB 0%, #fff 80%, #FDFDFD 100%);
    border-radius: 25px;
    border: 2px solid #8F9092;
    transition: all 0.2s ease;
    font-size: 16px;
    font-weight: 500;
    color: #606060;
    text-shadow: 0 2px #fff;
    padding: 9px 14px;
  }
  
.btn1:hover {
    box-shadow: 0 4px 3px 1px #FCFCFC, 0 6px 8px #D6D7D9, 0 -4px 4px #CECFD1, 0 -6px 4px #FEFEFE, inset 0 0 3px 3px #CECFD1;
}
  
.btn1:active {
    box-shadow: 0 4px 3px 1px #FCFCFC, 0 6px 8px #D6D7D9, 0 -4px 4px #CECFD1, 0 -6px 4px #FEFEFE, inset 0 0 5px 3px #999, inset 0 0 30px #aaa;
}
  
.btn1:focus {
    box-shadow: 0 4px 3px 1px #FCFCFC, 0 6px 8px #D6D7D9, 0 -4px 4px #CECFD1, 0 -6px 4px #FEFEFE, inset 0 0 5px 3px #999, inset 0 0 30px #aaa;
}
  
  
.btn2 {
    font-size: 17px;
    background: transparent;
    border: none;
    padding: 1em 1.5em;
    color: #ffedd3;
    text-transform: inherit;
    position: relative;
    transition: 0.5s ease;
    cursor: pointer;
  }
  
  .btn2::before {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 3px;
    width: 0;
    background-color: #ffc506;
    transition: 0.5s ease;
  }
  
  .btn2:hover {
    color: var(--accent-color);
    transition-delay: 0.5s;
  }
  
  .btn2:hover::before {
    width: 100%;
  }
  
  .btn2::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 0;
    width: 100%;
    background-color: #ffc506;
    transition: 0.4s ease;
    z-index: -1;
  }
  
  .btn2:hover::after {
    height: 100%;
    transition-delay: 0.4s;
    color: aliceblue;
  }
    

  .btn3 {
    --color: var(--accent-color);
    --color2: rgb(10, 25, 30);
    padding: 0.8em 1.75em;
    background-color: transparent;
    border-radius: 9px;
    border: .3px solid var(--color);
    transition: .5s;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    z-index: 1;
    font-weight: 400;
    font-size: 17px;
    text-transform: inherit;
    color: var(--color);
   }
   
   .btn3::after, .btn3::before {
    content: '';
    display: block;
    height: 100%;
    width: 100%;
    transform: skew(90deg) translate(-50%, -50%);
    position: absolute;
    inset: 50%;
    left: 25%;
    z-index: -1;
    transition: .5s ease-out;
    background-color: var(--color);
   }
   
   .btn3::before {
    top: -50%;
    left: -25%;
    transform: skew(90deg) rotate(180deg) translate(-50%, -50%);
   }
   
   .btn3:hover::before {
    transform: skew(50deg) rotate(180deg) translate(-50%, -50%);
   }
   
   .btn3:hover::after {
    transform: skew(50deg) translate(-50%, -50%);
   }
   
   .btn3:hover {
    color: var(--color2);
   }
   
   .btn3:active {
    filter: brightness(.7);
    transform: scale(.98);
   }


   .btn4 {
    --bg: var(--accent-color);
    --text-color: var(--accent-color);
    position: relative;
    border: none;
    background: var(--bg);
    color: var(--white);
    padding: 1em;
    font-weight: bold;
    text-transform: inherit;
    transition: 0.2s;
    border-radius: 9px;
    opacity: 0.8;
    letter-spacing: 1px;
    box-shadow: #c0392b 0px 7px 2px, #000 0px 8px 5px;
  }
  
  .btn4:hover {
    opacity: 1;
  }
  
  .btn4:active {
    top: 4px;
    box-shadow: #c0392b 0px 3px 2px,#000 0px 3px 5px;
  }
  
  
  .btn5{
  display: inline-block;
  padding: 0.5em 1em;
  text-decoration: none;
  border-radius: 4px;
  color: var(--white);
  background-image: -webkit-linear-gradient(45deg, #FFC107 0%, #ff8b5f 100%);
  background-image: linear-gradient(45deg, #FFC107 0%, #ff8b5f 100%);
  box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.29);
  border-bottom: solid 3px #c58668;
}

.btn5:active{
  -ms-transform: translateY(4px);
  -webkit-transform: translateY(4px);
  transform: translateY(4px);
  box-shadow: 0px 0px 1px rgba(0, 0, 0, 0.2);
  border-bottom: none;
}

    </style>
        
</head>

<body>

    

    <div>
    <header class="header-l08 footerpq__column">
        <div class="header-left">
            
            <div class="header-left-bottom flex">
                <div class="logo-l08">
                    <a class="flex" href="./">Plumiozimw
                        <img src="logo-black.svg"  alt="">
                    </a>
                </div>

                <div id="menu-togle" class="menu-icon">
                    <div class="menu-icon-line"></div>
                  </div>
            
                  <div id="mobile-nav" class="mobile-nav">
                    <ul class="mobile-nav__list">
                      <li class="mobile-nav__item"><a href="./" class="mobile-nav__link">Home</a></li>
                      <li class="mobile-nav__item"><a href="./#aboutUs" class="mobile-nav__link">About us</a></li>
                      <li class="mobile-nav__item"><a href="./#services" class="mobile-nav__link">Our Services</a></li>
                       
                      
                      <li class="mobile-nav__item"><a href="./#scrollspyTeam" class="mobile-nav__link">Comments</a></li>
                      
                    </ul>
                  </div>

                <div class="menu">
                    <ul class="flex list">
                      <li> 
                          <a class="link" href="./">Home</a>
                      </li>
                      <li>
                        <a class="link" href="./#aboutUs">About us</a>
                    </li>
                      <li>
                          <a class="link" href="./#services">Our Services</a>
                      </li>
                       
                    </ul>
                  </div>

            </div>
        </div>
        <div class="header-right">
            
            <div class="header-right-bottom">
                
            </div>
        </div>
    </header>

    <script>
        const menuToggle = document.querySelector("#menu-togle");
        const mobileNavContainer = document.querySelector("#mobile-nav");

        menuToggle.onclick = function () {
            menuToggle.classList.toggle("menu-icon-active");
            mobileNavContainer.classList.toggle("mobile-nav--active");
        };
    </script>

    <section class="hero-l08 profile--textph">
        <div>
            <div class="container-l08">
                <div class="hero-content">
                    <h1 class="">Welcome to Plumiozimw, your ultimate destination for practical and stylish everyday outfits. Discover curated clothing combinations designed to keep you comfortable and trendy every day. Let us help you express your unique style effortlessly with our expert guidance and modern fashion insights.</h1>
                    <div>
                        
                        
                    </div>    
                </div>
            </div>
    
        </div>
        <div class="hero-dec-top">
            <img src="pics/images_trFq0.jpg" alt="">
        </div>
    </section>
    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-discount__formnf{
		margin: 0px;
		padding: 0px;
		font-family: 'Yantramanav', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 275px 0px;
	}
	.bodyClass1-discount__formnf{
		background: #f8f5f1;
		color: #ffffff;
	}
	.bodyClass2-discount__formnf{
		background: #ffefcf;
		color: #fff;
	}
	.bodyClass3-discount__formnf{
		background: #fff;
		color: #111;
	}
	.wrapage-block-discount__formnf{
		background-size: 100%;
		width: 100%;
	}
	.box_main-discount__formnf{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-discount__formnf h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-discount__formnf p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-discount__formnf{
		text-align: start;
	}
	.mainBlock-discount__formnf ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-discount__formnf ul>li span{
		font-weight: bold;
	}
	.mainBlock-discount__formnf{
		max-width: 1015px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 15px;
	}
	.mainBlock-discount__formnf .cBlock-discount__formnf{
		text-align: start;
	}

	.bodyClass3-discount__formnf .mainBlock-discount__formnf{
		background: none;
		border-top: 2px solid #ffefcf;
		border-bottom: 2px solid #ffefcf;
	}
	.bodyClass2-discount__formnf .mainBlock-discount__formnf{
		background: #000000;
		color: #fff !important;
		box-shadow: 0px 0px 15px #000000;
	}
	.bodyClass2-discount__formnf .mainBlock-discount__formnf p{
		color: #fff !important;
	}
	.bodyClass1-discount__formnf .mainBlock-discount__formnf{
		background: #228CA8;
		color: #ffffff;
		border-left: 2px solid #151515;
	}
	.bodyClass1-discount__formnf .mainBlock-discount__formnf p{
		color: #ffffff !important;
	}
	.order-discount__formnf{
		font-size: 18px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-discount__formnf p{
			padding: 0px 15px;
		  }
		  .box_main-discount__formnf h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-discount__formnf{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-discount__formnf{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-discount__formnf" id="mainWrapp-discount__formnf">


	<div class="wrapage-block-discount__formnf">
		<div class="box_main-discount__formnf">
			<div class="mainBlock-discount__formnf">
				<h2>We sincerely thank you for your interest and subscription on our website! We are delighted to have you among our subscribers.</h2>
<p>Now you will be among the first to learn about our new arrivals, promotions, exclusive offers, and the latest news. We promise to send only the most relevant and interesting information!</p>
<p>A few things to enhance your experience:</p>
<ul>
    <li><span>Personalization:</span> If you have specific interests or preferences, please specify them in your profile settings so that we can send you the most relevant offers and news.</li>
    <li><span>No spam:</span> We respect your time and mailbox. Therefore, we promise not to overwhelm you with unnecessary information.</li>
    <li><span>Your feedback matters:</span> If you have any wishes, feedback, or suggestions, feel free to share them with us. Your opinion helps us to improve!</li>
</ul>
<p>If you accidentally subscribed or decide to unsubscribe in the future, you can always do so by following the corresponding link in any email from us.</p>
			</div>
		</div>
	</div>


</div>



    <footer class="footer-l08 wrapperxy-modal">
        <div class="container-l08">
            <div class="services-cons-part flex">
                <div class="services-cons">
                    <h4>Let Plumiozimw guide you to effortless style and practical wardrobe solutions every day.</h4>
                </div>
                <ul class="list">
                    <li><a href="./#services" class="link-secondary">Our Services</a></li>
                    <li><a href="./#aboutUs" class="link-secondary">About us</a></li>
                    
                    <li><a href="./#scrollspyTeam" class="link-secondary">Comments</a></li>
                    
                </ul>
                
            </div>
            

            <div class="footer-bottom flex">
                <div class="copyright">
                    <p class="copiright">&#169; <span>Plumiozimw</span> 2026</p>
                </div>
                <ul class="flex list">
                    <li><a class="link-politics" href="policy.html">Privacy policy</a></li>
                    <li>/</li>
                    <li><a class="link-politics" href="terms.html">Terms & Conditions</a></li>
                    <li>/</li>
                    <li><a class="link-politics" href="disclaimer.html">Disclaimer</a></li>
                </ul>
            </div>

        </div>
    </footer>

    </div>
    

</body>
</html>
