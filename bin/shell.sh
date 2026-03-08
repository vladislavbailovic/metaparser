#!/bin/bash

set -xe

docker build \
	--build-arg UID=$(id -u) \
	--build-arg GID=$(id -g) \
	. -t metaparser
docker run --rm -it \
	-v${PWD}:/app \
	-v${PWD}/data:/mnt/data \
	metaparser:latest bash
