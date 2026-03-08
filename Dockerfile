FROM php:8.5-cli

WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN apt-get update \
    && apt-get install -y git unzip \
	&& rm -rf /var/lib/apt/lists/*

ARG UID=1000
ARG GID=1000
RUN groupadd -g $GID appgroup \
	&& useradd -u $UID -g appgroup -m appuser
RUN chown -R appuser:appgroup /app
USER appuser

CMD ["tail", "-f", "/dev/null"]

