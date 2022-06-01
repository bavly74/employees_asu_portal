let visitsCount = document.querySelector(".visits-progress span");
let start = 0;

// get radius of the circle
const circle = document.querySelector(
    ".visits-progress circle:last-of-type"
);

const circleRadius = +circle.getAttribute("r");

// calculate circumference of the circle Rule [r * 2 * Math.PI]

const circumference = +((circleRadius * 2 * Math.PI) / 2).toFixed(3);

// set stroke-dasharray attribute

circle.style.strokeDasharray = circumference + " " + circumference;

let i = setInterval(function () {
    // get data-number which contains total number of visits
    const total = +visitsCount.getAttribute("data-number");

    // [2] get increment level
    let incrementBy;
    if (total >= 1000000) {
        incrementBy = total;
    } else {
        incrementBy = total / 400;
    }

    start += incrementBy;

    if (start <= Number(total)) {
        // [3] update content with numbers
        let numFormat;
        let number = +Math.round(start);
        if (number > 999 && number < 1000000) {
            let result = +(number / 1000);
            if (result % 1 === 0) {
                numFormat = result + "K";
            } else {
                numFormat = result.toFixed(2) + "K";
            }
        } else if (number >= 1000000) {
            let result = +(number / 1000000);
            if (result % 1 === 0) {
                numFormat = result + "M";
            } else {
                numFormat = result.toFixed(1) + "M";
            }
        } else {
            numFormat = String(number);
        }
        visitsCount.textContent = numFormat;
    }
    if (start == total) {
        clearInterval(i);
    }
});
