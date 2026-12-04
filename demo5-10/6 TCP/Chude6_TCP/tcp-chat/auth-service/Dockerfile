FROM node:18-alpine
WORKDIR /app
COPY auth-service/package.json ./auth-service/
RUN cd auth-service && npm install
COPY shared ./shared
COPY auth-service ./auth-service

WORKDIR /app/auth-service
CMD ["npm", "start"]