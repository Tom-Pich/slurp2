// roll a dice expression and return expression an result
export function roll(code) {
	let result = 0,
		x,
		y,
		op,
		z;
	let match = /^(\d+)d(\d{0,3})([+-/*]*)([0-9\.]+)*/.exec(code);

	if (match === null) {
		result = isNaN(parseInt(code)) ? 0 : parseInt(code);
		((x = 0), (y = ""), (op = "+"), (z = result));
	} else {
		x = parseInt(match[1]);
		y = match[2] != "" ? parseInt(match[2]) : 6;
		op = match[3] != "" ? match[3] : "+";
		z = match[4] != undefined && match[4] != "" ? parseFloat(match[4]) : 0;

		// handling special cases: 1d-2 = 1d5-1, 1d-3 = 1d4-1, 1d-4 = 1d3-1, 1d-5=1d2-1
		if (x === 1 && y === 6 && op === "-" && z >= 2) {
			switch (z) {
				case 2:
					result = Math.floor(Math.random() * 5);
					break;
				case 3:
					result = Math.floor(Math.random() * 4);
					break;
				case 4:
					result = Math.floor(Math.random() * 3);
					break;
				case 5:
					result = Math.floor(Math.random() * 2);
					break;
				default:
					result = 0;
			}
		}

		// regular dices throw
		else {
			for (let i = 0; i < x; i++) {
				result += Math.floor(Math.random() * y) + 1;
			}
			switch (op) {
				case "+":
					result += z;
					break;
				case "-":
					result -= z;
					break;
				case "*":
					result *= z;
					break;
				case "/":
					result /= z;
					break;
			}
		}
	}
	let expression = `${x}d${y === 6 ? "" : y}${op}${z}`;
	expression = expression.replace("+0", "");
	expression = expression.replace("-0", "");
	//console.log({ expression: expression, result: result });
	return { expression: expression, result: result };
}

// given a score and a 3d roll result, returns the MR and the symbol of outcome status
export function scoreTester(score, roll) {
	const MR = score - roll;

	let critical = 0;
	if (roll === 18) {
		critical = -1;
	} else if (roll === 17) {
		critical = score >= 16 ? 0 : -1;
	} else if (roll === 4) {
		critical = score <= 5 ? 0 : 1;
	} else if (roll === 3) {
		critical = 1;
	} else if (MR <= -10) {
		critical = -1;
	} else if (MR >= 10 && roll <= 7) {
		critical = 1;
	}

	let outcomeSymbol = MR >= 0 ? "🟢" : "🔴";
	if (critical === -1) outcomeSymbol = "😖";
	if (critical === 1) outcomeSymbol = "😎";

	return { MR: MR, symbol: outcomeSymbol, critical: critical };
}

// get a random localisation for a hit
export async function getLocalisation() {
    const data = new FormData();
    data.append("roll", roll("3d").result);
    const result = await fetch("/api/localisation-table", {
        method: "post",
        body: data,
    })
        .then((result) => result.json())
        .then((result) => result.data);
    return result;
}