import { animate_navBar, lenisFunction, toggleMenu } from "./global.js"

function heroAnimation()
{
    gsap.registerPlugin(SplitText)

    const split = SplitText.create('.hero .title', {type: "words, chars"})

    console.log(split)


    const tl = gsap.timeline()

    tl.from(split.words, {
        y: -100,
        opacity: 0,
        rotation: "random(-80, 80)",
        duration: 0.7, 
        ease: "back",
        stagger: 0.15
    })
    .from('.hero .explain', {
        yPercent: -50,
        opacity: 0,
        duration: 0.7
    })
    .from('.hero .cta button:first-child', {
        x: 400,
        opacity: 0,
        ease: "back",
    })
    .from('.hero .cta button:last-child', {
        xPercent: -100,
        opacity: 0,
        ease: "back", 
    })

}

window.onload = ()=>{
    animate_navBar()
    toggleMenu()
    lenisFunction()
    heroAnimation()
}