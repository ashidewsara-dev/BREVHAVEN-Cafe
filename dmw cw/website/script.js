//smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
    });
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
    //product hover animations
    const productCards=document.querySelectorAll('.product-card');
    productCards.forEach(card=>{
        card.addEventListener('mouseenter',()=>{
            this.Style.transform='translateY(-15px)'
        });
        card.addEventListener('mouseleave',function(){
           this.style.transform='translateY(0)' 
        });
    });