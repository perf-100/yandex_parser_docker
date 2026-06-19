const { chromium } = require('playwright');

async function getReviewCount(page) {
    return page.evaluate(() => {
        return document.querySelectorAll(
            '.business-reviews-card-view__review'
        ).length;
    });
}

async function scrollToEnd(page, container) {

    let previousCount = 0;
    let unchangedIterations = 0;

    while (unchangedIterations < 3) {
        await container.evaluate(el => {
            el.scrollTop = el.scrollHeight;
        });

        await page.waitForTimeout(1200);

        const count = await getReviewCount(page);

        if (count === previousCount) {
            unchangedIterations++;
        } else {
            unchangedIterations = 0;
        }

        previousCount = count;
    }
}

async function extractData(page) {

    return page.evaluate(() => {
        const reviews = Array.from(
            document.querySelectorAll(
                '.business-reviews-card-view__review'
            )
        ).map(node => ({
            author: node.querySelector(
                '.business-review-view__author-name span'
            )?.innerText || null,

            date: node.querySelector(
                '.business-review-view__date'
            )?.innerText?.trim() || null,

            text: node.querySelector(
                '.business-review-view__body'
            )?.innerText?.trim() || null,

            rating: node.querySelector(
                'meta[itemprop="ratingValue"]'
            )?.content || null,
        }));

        return {
            rating: parseFloat(
                document
                    .querySelector(
                        '.business-summary-rating-badge-view__rating'
                    )
                    ?.innerText
                    .replace(',', '.')
                    .match(/[\d.]+/)?.[0] ?? 0
            ),

            ratings_count: parseInt(
                document
                    .querySelector(
                        '.business-rating-amount-view'
                    )
                    ?.innerText
                    .replace(/\D/g, '') ?? 0,
                10
            ),

            reviews_count: parseInt(
                document
                    .querySelector(
                        '.card-section-header__title'
                    )
                    ?.innerText
                    .replace(/\D/g, '') ?? 0,
                10
            ),

            reviews,
        };
    });
}

function isNotFound(page) {
    return page.evaluate(() => {
        return !!document.querySelector('.content-panel-error-view');
    });
}

(async () => {

    let browser;

    try {
        const url = process.argv[2];

        if (!url) {
            throw new Error('URL не передан');
        }

        browser = await chromium.launch({
            headless: true,
            executablePath: '/usr/bin/google-chrome',
            args: [
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-crash-reporter',
                '--disable-crashpad',
            ],
        });

        const page = await browser.newPage();

        await page.goto(url, {
            waitUntil: 'networkidle',
            timeout: 60000,
        });

        const container = await page.waitForSelector(
            '.scroll__container',
            {
                timeout: 15000,
            }
        );

        if (!container) {
            throw new Error('Не найден контейнер с отзывами');
        }

        await scrollToEnd(page, container);

        const notFound = await isNotFound(page);

        const result = await extractData(page);

        if (notFound) {
            throw new Error('Компания не найдена');
        }

        if (!result.reviews || result.reviews.length === 0) {
            throw new Error('Не удалось получить отзывы');
        }

        console.log(
            JSON.stringify(result)
        );

    } catch (error) {
        console.error(
            JSON.stringify({
                error: true,
                message: error.message,
            })
        );

        process.exit(1);

    } finally {
        if (browser) {
            await browser.close();
        }
    }

})();