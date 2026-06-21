<style>
* a{
    text-decoration:none;
    color:#333333;	
}
* a:hover{
    text-decoration: underline;
}
body{
    margin:0px;
    padding:0px;
}
#mainarea{
    width:1520px;
    height:1840px;
}
#toparea{
    width:auto;
    height:35px;
    background:#34362D;
}
#tbox1{
    width:160px;
    height:35px;
    background:none;
    position:relative;
    left:200px;
    float:left;
}
#tbox1 h5{
    color:rgb(255,255,255);
    font:bold 11px arial;
    padding:4px 2px;
    line-height:15px;
    position:relative;
    top:-16px;
}
#tbox1 h5:hover{
    color:#A6B71B;
}
#tbox1 h4{
    color:#FFF;
    font:bold 11px arial;
    padding:4px 2px;
    line-height:15px;
    position:relative;
    top:-77px;
}
#tbox1 h4:hover{
    color:#A6B71B;
}
#tbox2{
    width:130px;
    height:15px;
    background:none;
    float:left;
    position:relative;
    left:783px;
    padding:10px 9px;
    border-left:solid 1px #6F7360;
}
#tbox2 h5{
    color:rgb(255,255,255);
    position:relative;
    top:-17px;
    font:11px times;
}
#tbox2:hover{
    background:#A6B71B;
}
#tbox3{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    float:left;
    position:relative;
    left:781px;
}
#tbox3:hover{
    background:#A6B71B;
}
#tbox4{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox4 ul{
    list-style:none;
    margin:0px -11px;
    padding:0px;
}
#tbox4 ul li a:link,#tbox4 ul li a:visited{
    background:#34362D;
    color:#fff;
    padding:5px 10px;
    font:15px arial;
    display:none;
    border-bottom:solid 1px #6F7360;
}
#tbox4 ul li a:hover{
    background:#fff;
    color:#000;
}
#tbox4 ul li:last-child a:link{
    background:#fff;
    color:#000;
}
#tbox4 ul li:last-child a:hover{
    background:grey;
    color:#fff;
}
#tbox4:hover{
    background:#A6B71B;
}
#tbox4:hover ul li a{
    display:block;
    position:relative;
    z-index:2000;
}
#tbox5{
    width:20px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox5 ul{
    list-style:none;
    margin:0px -10px;
    padding:0px;
}
#tbox5 ul li a:link{
    width:20px;
    background:#34362D;
    color:none;
    padding:5px 10px;
    font:15px arial;
    display:none;
    border-bottom:solid 1px #6F7360;					
}
#tbox5:hover{
    background:#A6B71B;
}
#tbox5:hover ul li a{
    display:block;
    position:relative;
    z-index:2000;
}
#tbox5 ul li:hover a{
    background:#fff;
}
#tbox6{
    width:22px;
    height:25px;
    background:none;
    padding:5px 10px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:781px;
}
#tbox6:hover{
    background:#A6B71B;
}
#tbox7{
    width:60px;
    height:30px;
    background:none;
    padding:2px;
    border-left:solid 1px #6F7360;
    float:left;
    position:relative;
    left:780px;
}
#tbox7 h5{
    color:rgb(255,255,255);
    font:12px times;
    padding:3px 2px 2px 5px;
    position:relative;
    top:-15px;
}
#tbox7:hover{
    background:#A6B71B;
}

#menuarea{
    width:100%;
    height:100px;
    background:#fff;
    border-right:solid 1px #E2E2DC;
    position:sticky;
    top:0px;
    z-index:1500;
}
#mbox{
    width:280px;
    height:100px;
    background:none;
    position:relative;
    left:185px;
}
#logo{
    width:80px;
    height:90px;
    background:none;
    margin:0px;
    padding:5px 10px;
    float:left;
    position:relative;
    left:165px;
}
#text{
    width:185px;
    height:70px;
    background:none;
    padding:0px 0px;
    float:left;
    position:relative;
    left:155px;
}
#text h4{
    font:bold 22px arial;
    line-height:1px;
    position:relative;
    top:10px;
    left:9px;
}
#text h6{
    font:16px georgia;
    line-height:0px;
    color:#373744;
    position:relative;
    top:-6px;
    left:9px;
    letter-spacing:1px;
}
#home{
    color:#333333;
    width:72px;
    height:20px;
    background:none;
    position:relative;
    left:230px;
    float:left;
    text-align:center;
}
#home a:link{
    width:auto;
    color:#333333;
    text-decoration:none;
    font:15px arial;
    display:block;
    padding:40px 0px;
}
#home a:hover{
    background:#EEEEEE;
    text-decoration:underline;
}
.menu{
    width:129px;
    height:20px;
    position:relative;
    left:230px;
    float:left;
    text-align:center;
    padding:40px 1px;
    border-left:solid 1px #E2E2DC;
    font:15px arial;
}
.menu a:link,.menu a:visited{
    padding:40px 1px; 
}
.menu:hover{
    background:#EEEEEE;
}
.menu ul{
    list-style:none;
    margin:43px -2px;
    padding:0px;
}
.menu ul li{
    float:left;
    background:#fff;
}
.menu ul li a:link,.menu ul li a:visited{
    width:200px;
    font:15px arial;
    text-align:left;
    margin:0px;
    padding:5px 20px;
    border-bottom:none;
    display:none;
    z-index:1500;
    transition:all 0.6s;
}
.menu:hover ul li a{
    display:block;
}
.menu ul li:hover a{
    transform:translate(10px);
}
.menu ul li ul{
    display:none;
}
.menu ul li:hover ul{
    width:250px;
    display:block;
    position:absolute;
    margin:-27px 0px 0px 240px;
    background:#fff;
}
.menu ul li ul li{
        transition-property: all;
        transition-duration: 0.6s;
}
.menu ul li ul li:hover{
        transform:translateX(10px);
}</style>
<div id="mainarea">
		
			<div id="toparea">
				<div id="tbox1">
					<h5>भारत सरकार</h5><br><h4>GOVERNMENT OF INDIA</h4>
				</div>
				
					<div id="tbox3"><img src="images/icon1.png" ></div>
					<div id="tbox4">
						<img src="images/icon2.png">
						<ul>
							<li><a href="#">A<sup>+</sup></a></li>
							<li><a href="#">A</a></li>
							<li><a href="#">A<sup>-</sup></a></li>
							<li><a href="#">A</a></li>
						</ul>
					</div>
					<div id="tbox5">
						<img src="images/icon3.png">
							<ul>
								<li><a href="www.twitter.com"><img src="images/twitter.png" ></a></li>
								<li><a href="https://www.bing.com/videos/riverview/relatedvideo?pglt=299&q=youtube+territorial+army+link&cvid=b7566714eda341418954ec2b0363f0a5&gs_lcrp=EgRlZGdlKgYIABBFGDkyBggAEEUYOdIBCTE0MTg4ajBqMagCCLACAQ&ucpdpc=UCPD&PC=HCTS&ru=%2fsearch%3fpglt%3d299%26q%3dyoutube%2bterritorial%2barmy%2blink%26cvid%3db7566714eda341418954ec2b0363f0a5%26gs_lcrp%3dEgRlZGdlKgYIABBFGDkyBggAEEUYOdIBCTE0MTg4ajBqMagCCLACAQ%26FORM%3dANNTA1%26ucpdpc%3dUCPD%26PC%3dHCTS&mmscn=vwrc&mid=20E72A9AEAB2E34A661520E72A9AEAB2E34A6615&FORM=WRVORC&ntb=1&msockid=1e8d374c109f11f0a4c621065c02e123"><img src="images/youtube.png"></a></li>
								<li><a href="www.facebook.com"><img src="images/fb.png"></a></li>
							</ul>
					</div>
					<div id="tbox7"><h5>Account</h5></div>
					
			</div>
			<div id="menuarea">
					<div id="logo">
						<img src="images/logo.png">	
					</div>
					<div id="text">
						<h4>Territorial Army</h4>
						<h6>Government of India</h6>
					</div>
					<div id="home"><a href="http://localhost/major-project/index.php" >HOME</a></div>
						<div class="menu"><a href="http://localhost/major-project/qad.php">REQUIREMENTS</a>
							<ul>
								<li><a href="http://localhost/major-project/qad.php" >qualification and documentation</a></li>
								<li><a href="http://localhost/major-project/pp.php">Physical process</a></li>
								<li><a href="http://localhost/major-project/mp.php" >Medical Test</a>
									
								</li>
							</ul>
						</div>
						<div class="menu"><a href="http://localhost/major-project/phy.php" title="paper material">TUTORIALS</a>
							<ul>
									<li><a href="http://localhost/major-project/phy.php" title="Eligibility Check">paper Tuoirials</a></li>
									<li><a href="http://localhost/major-project/yt.php" title="Join as an Officer">Youtube Tutorials</a></li>
							</ul>	
						</div>
						<div class="menu"><a href="http://localhost/major-project/cquiz.php">QUIZ TEST</a>
							<ul>
								<li><a href="http://localhost/major-project/cquiz.php" >Computer</a></li>
								<li><a href="http://localhost/major-project/squiz.php">Science</a></li>
								<li><a href="http://localhost/major-project/mquiz.php" >Math</a></li>
								</ul>
								</div>
						<div class="menu"><a href="http://localhost/major-project/form.php">PROGRESS</a>
						</div>
				</div>